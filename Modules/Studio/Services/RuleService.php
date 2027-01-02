<?php

declare(strict_types=1);

namespace Modules\Studio\Services;

use App\Models\SystemModule;
use App\Training\DependencyGraph;
use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Modules\Studio\Models\Field;
use Modules\Studio\Models\Rule;
use Spatie\Permission\Models\Role;

final class RuleService
{
    private const MAX_CONDITIONS = 20;
    private const MAX_STEPS = 20;
    private const MAX_RULES = 200;
    private const GROUP_KEYS = ['logic', 'conditions'];
    private const TYPES = [
        'string' => 'string', 'text' => 'text', 'textarea' => 'text', 'email' => 'string',
        'url' => 'string', 'integer' => 'integer', 'int' => 'integer', 'number' => 'decimal',
        'decimal' => 'decimal', 'date' => 'date', 'datetime' => 'datetime',
        'boolean' => 'boolean', 'bool' => 'boolean', 'select' => 'select', 'radio' => 'select',
    ];

    public function enabled(): bool
    {
        $metadata = require dirname(__DIR__).'/Config/config.php';
        if (!($metadata['enabled'] ?? true) || !config('studio.enabled', true)) {
            return false;
        }
        if (!Schema::hasTable('system_modules')) {
            return true;
        }

        return (bool) (SystemModule::query()->where('code', 'Studio')->value('enabled') ?? true);
    }

    /** Các mã vai trò đến từ guard web của ERP, không nhận danh mục từ client. */
    public function roles(): array
    {
        $labels = ['manager' => 'Quản lý', 'accountant' => 'Kế toán', 'director' => 'Giám đốc'];
        $roles = [];
        foreach (Role::query()->where('guard_name', 'web')->orderBy('name')->pluck('name') as $name) {
            $roles[$name] = $labels[$name] ?? $name;
        }

        return $roles;
    }

    public function fields(string $entity = Rule::ENTITY): array
    {
        if ($entity !== Rule::ENTITY) {
            return [];
        }
        // Field.php trên nhánh MF-03 có thể chưa khai báo class. Cùng schema của MF-01.
        $query = class_exists(Field::class) && is_subclass_of(Field::class, \Illuminate\Database\Eloquent\Model::class)
            ? Field::query()
            : DB::table('studio_field_definitions');
        $rows = $query->where('object_type', $entity)->orderBy('field_key')
            ->get(['field_key', 'field_type', 'label', 'options', 'status']);

        $fields = ['priority' => ['label' => 'Mức ưu tiên', 'type' => 'integer', 'options' => []]];
        // Chỉ dùng mẫu delivery_note khi chưa có bản ghi metadata nào của SampleOrder.
        if ($rows->isEmpty()) {
            $fields['delivery_note'] = ['label' => 'Ghi chú giao hàng', 'type' => 'string', 'options' => []];
        }
        foreach ($rows as $row) {
            $key = (string) $row->field_key;
            unset($fields[$key]);
            $type = self::TYPES[strtolower((string) $row->field_type)] ?? null;
            if (!$type || !in_array($row->status, ['draft', 'active', 'published'], true)
                || !preg_match('/^[A-Za-z][A-Za-z0-9_]{0,99}$/D', $key)
                || in_array($key, config('studio.reserved_fields', ['id', 'owner_id', 'is_super_admin', 'permissions', 'created_at', 'updated_at', 'deleted_at']), true)) {
                continue;
            }
            $options = [];
            if ($type === 'select') {
                $items = is_string($row->options) ? json_decode($row->options, true) : $row->options;
                if (!is_array($items)) {
                    continue;
                }
                foreach (array_is_list($items) ? $items : array_keys($items) as $option) {
                    $value = is_array($option) ? ($option['value'] ?? null) : $option;
                    if (is_string($value) || is_int($value)) {
                        $options[] = $value;
                    }
                }
                if (!$options) {
                    continue;
                }
            }
            $fields[$key] = ['label' => (string) $row->label, 'type' => $type, 'options' => $options];
        }
        foreach ($fields as &$field) {
            $field['operators'] = $this->operators($field['type']);
        }
        unset($field);

        return $fields;
    }

    private function operators(string $type): array
    {
        $ops = ['is_empty', 'is_not_empty'];
        if ($type !== 'text') {
            array_push($ops, 'eq', 'neq');
        }
        if (in_array($type, ['integer', 'decimal', 'date', 'datetime'], true)) {
            array_push($ops, 'gt', 'gte', 'lt', 'lte', 'between');
        }
        if (in_array($type, ['string', 'text'], true)) {
            array_push($ops, 'contains', 'starts_with');
        }
        if (in_array($type, ['string', 'integer', 'select'], true)) {
            array_push($ops, 'in', 'not_in');
        }

        return $ops;
    }

    public function drafts(): array
    {
        return $this->definitions(Rule::DRAFT);
    }

    private function definitions(string $status): array
    {
        $rows = Rule::query()->where('object_type', Rule::ENTITY)->where('status', $status)
            ->orderBy('id')->limit(self::MAX_RULES + 1)->get();
        $this->check($rows->count() <= self::MAX_RULES, 'rules', 'Quá 200 quy tắc trong cùng phạm vi.');

        return $this->ordered($rows->map(fn (Rule $row): array => $row->definition())->all());
    }

    private function ordered(array $rules): array
    {
        usort($rules, static fn (array $a, array $b): int =>
            [$a['priority_order'], $a['id'] ?? PHP_INT_MAX] <=> [$b['priority_order'], $b['id'] ?? PHP_INT_MAX]);

        return $rules;
    }

    private function draft(int $id): Rule
    {
        return Rule::query()->where('object_type', Rule::ENTITY)->where('status', Rule::DRAFT)
            ->lockForUpdate()->findOrFail($id);
    }

    public function saveDraft(array $data, ?int $id = null): Rule
    {
        abort_unless($this->enabled(), 404);

        return DB::transaction(function () use ($data, $id): Rule {
            $rule = $id === null ? new Rule() : $this->draft($id);
            if ($id === null) {
                $count = Rule::query()->where('object_type', Rule::ENTITY)->where('status', Rule::DRAFT)->count();
                $this->check($count < self::MAX_RULES, 'rules', 'Đã có 200 bản nháp.');
            }
            [$dsl, $steps] = $this->compile($data['dsl'], $this->fields(), $this->roles());
            $rule->setDefinition(trim($data['name']), $data['priority_order'], $dsl, $steps);
            $rule->saveOrFail();

            return $rule;
        });
    }

    public function deleteDraft(int $id): void
    {
        abort_unless($this->enabled(), 404);
        DB::transaction(fn () => $this->draft($id)->delete());
    }

    /** Dùng cho ERP: không bao giờ áp quy tắc nháp vào phiếu thật. */
    public function evaluate(string $entity, array $sample): array
    {
        if ($entity !== Rule::ENTITY || !$this->enabled()) {
            return $this->emptyResult();
        }
        $rules = $this->definitions(Rule::PUBLISHED);

        return !$rules ? $this->emptyResult() : $this->run($rules, $sample, $this->fields(), $this->roles());
    }

    /** Chỉ đọc snapshot và metadata. Không tạo phiếu, lưu nháp hay phát sự kiện duyệt. */
    public function simulate(array $data): array
    {
        if (!$this->enabled()) {
            return $this->emptyResult();
        }
        $rules = ($data['include_drafts'] ?? false) ? $this->drafts() : [];
        $id = $data['editing_id'] ?? null;
        if ($id !== null) {
            $rules = array_filter($rules, static fn (array $row): bool => $row['id'] !== $id);
        }
        $rules[] = ['id' => $id, 'name' => $data['name'], 'priority_order' => $data['priority_order'], 'dsl' => $data['dsl']];

        return $this->run($rules, $data['sample'], $this->fields(), $this->roles());
    }

    private function emptyResult(): array
    {
        return [
            'passed' => true, 'matched_rules' => [], 'missing_required_fields' => [],
            'readonly_fields' => [], 'approval_steps' => [], 'validation_errors' => [],
        ];
    }

    /** Đánh giá thuần trong bộ nhớ, dùng chung cho cả bản nháp và bản đang áp dụng. */
    public function run(array $rules, array $sample, array $fields, array $roles): array
    {
        $result = $this->emptyResult();
        if (!$rules) {
            return $result;
        }
        $this->check(count($rules) <= self::MAX_RULES, 'rules', 'Tối đa 200 quy tắc.');
        foreach ($sample as $key => $value) {
            $this->check(isset($fields[$key]), 'sample', 'Dữ liệu thử có trường không hợp lệ.');
            if (!$this->blank($value)) {
                $this->typed($value, $fields[$key], "sample.$key");
            }
        }

        foreach ($this->ordered($rules) as $row) {
            [$dsl, $steps] = $this->compile($row['dsl'], $fields, $roles);
            if (!$this->matches($dsl['when'], $sample, $fields)) {
                continue;
            }
            $result['matched_rules'][] = [
                'id' => $row['id'] ?? null, 'name' => $row['name'], 'priority_order' => $row['priority_order'],
            ];
            foreach ($dsl['actions'] as $action) {
                if ($action['type'] === 'require_field' && $this->blank($sample[$action['field']] ?? null)) {
                    $result['missing_required_fields'][] = $action['field'];
                }
                if ($action['type'] === 'set_readonly') {
                    $result['readonly_fields'][] = $action['field'];
                }
            }
            foreach ($steps as $step) {
                $result['approval_steps'][] = $step + ['rule_id' => $row['id'] ?? null];
            }
        }
        foreach (['missing_required_fields', 'readonly_fields'] as $key) {
            $result[$key] = array_values(array_unique($result[$key]));
        }
        $result['passed'] = !$result['missing_required_fields'];

        return $result;
    }

    private function check(bool $ok, string $path, string $message): void
    {
        if (!$ok) {
            throw ValidationException::withMessages([$path => [$message]]);
        }
    }

    private function shape(mixed $node, array $keys, string $path): void
    {
        $this->check(is_array($node) && count($node) === count($keys)
            && !array_diff(array_keys($node), $keys), $path, 'Cấu trúc DSL thiếu hoặc thừa thuộc tính.');
    }

    private function items(mixed $list, int $max, string $path, int $min = 1): void
    {
        $this->check(is_array($list) && array_is_list($list) && count($list) >= $min && count($list) <= $max,
            $path, "Danh sách phải có từ $min đến $max phần tử.");
    }

    private function field(mixed $key, array $fields, string $path): array
    {
        $this->check(is_string($key) && isset($fields[$key]), $path, 'Trường không tồn tại hoặc đã ngừng sử dụng.');

        return $fields[$key];
    }

    /** Kiểm tra toàn bộ cây trước khi so khớp, kể cả nhánh OR không chạy. */
    private function compile(array $dsl, array $fields, array $roles): array
    {
        $this->shape($dsl, ['version', 'entity', 'when', 'actions'], 'dsl');
        $this->check($dsl['version'] === 1 && $dsl['entity'] === Rule::ENTITY, 'dsl', 'Sai phiên bản hoặc đối tượng.');
        $count = 0;
        $this->validateGroup($dsl['when'], $fields, 1, $count, 'dsl.when');
        $this->items($dsl['actions'], 20, 'dsl.actions');
        $flags = $steps = [];
        foreach ($dsl['actions'] as $i => $action) {
            $path = "dsl.actions.$i";
            $type = is_array($action) ? ($action['type'] ?? null) : null;
            if ($type === 'require_approval') {
                $this->shape($action, ['type', 'steps', 'edges'], $path);
                $this->check(!$steps, $path, 'Mỗi quy tắc chỉ gắn một tuyến duyệt.');
                [$steps, $edges] = $this->approval($action['steps'], $action['edges'], $roles);
                $dsl['actions'][$i]['edges'] = $edges;
                continue;
            }
            $this->check(in_array($type, ['require_field', 'set_readonly'], true), $path, 'Hành động không được phép.');
            $this->shape($action, ['type', 'field'], $path);
            $key = $action['field'];
            $this->field($key, $fields, "$path.field");
            $this->check(!isset($flags[$key]) || $flags[$key] === $type, $path,
                "Trường $key không thể vừa bắt buộc nhập vừa chỉ đọc.");
            $flags[$key] = $type;
        }

        return [$dsl, $steps];
    }

    private function validateGroup(mixed $group, array $fields, int $depth, int &$count, string $path): void
    {
        $this->check($depth <= 2, $path, 'Chỉ cho phép nhóm gốc và một cấp nhóm con.');
        $this->shape($group, self::GROUP_KEYS, $path);
        $this->check(in_array($group['logic'], ['AND', 'OR'], true), $path, 'Chỉ dùng AND hoặc OR.');
        $this->items($group['conditions'], self::MAX_CONDITIONS, $path);
        foreach ($group['conditions'] as $i => $node) {
            $at = "$path.conditions.$i";
            if (is_array($node) && array_key_exists('logic', $node)) {
                $this->validateGroup($node, $fields, $depth + 1, $count, $at);
                continue;
            }
            $this->check(++$count <= self::MAX_CONDITIONS, $at, 'Tối đa 20 điều kiện trên toàn bộ quy tắc.');
            $this->check(is_array($node), $at, 'Điều kiện phải là một đối tượng.');
            $field = $this->field($node['field'] ?? null, $fields, "$at.field");
            $op = $node['operator'] ?? null;
            $this->check(in_array($op, $this->operators($field['type']), true), "$at.operator",
                'Toán tử không được phép cho kiểu trường này.');
            if (in_array($op, ['is_empty', 'is_not_empty'], true)) {
                if (array_key_exists('value', $node) && $node['value'] === null) {
                    unset($node['value']);
                }
                $this->shape($node, ['field', 'operator'], $at);
                continue;
            }
            $this->shape($node, ['field', 'operator', 'value'], $at);
            $v = $node['value'];
            if (in_array($op, ['between', 'in', 'not_in'], true)) {
                $this->items($v, $op === 'between' ? 2 : 100, "$at.value", $op === 'between' ? 2 : 1);
                foreach ($v as $j => $item) {
                    $this->typed($item, $field, "$at.value.$j");
                }
                if ($op === 'between') {
                    $this->check($this->compare($v[0], $v[1], $field['type']) <= 0, $at, 'Cận dưới lớn hơn cận trên.');
                }
            } else {
                $this->typed($v, $field, "$at.value");
            }
        }
    }

    private function blank(mixed $value): bool
    {
        return $value === null || $value === [] || (is_string($value) && preg_match('/^\s*$/uD', $value) === 1);
    }

    private function typed(mixed $value, array $field, string $path): void
    {
        $ok = match ($field['type']) {
            'integer' => is_int($value),
            'decimal' => is_int($value) || (is_float($value) && is_finite($value)),
            'boolean' => is_bool($value),
            'string', 'text' => is_string($value) && strlen($value) <= 4096 && !$this->blank($value),
            'select' => in_array($value, $field['options'], true),
            'date', 'datetime' => is_string($value) && $this->validDate($value, $field['type']),
            default => false,
        };
        $this->check($ok, $path, "Giá trị không hợp lệ cho kiểu {$field['type']}.");
    }

    private function validDate(string $value, string $type): bool
    {
        $pattern = $type === 'date'
            ? '/^(\d{4})-(\d{2})-(\d{2})$/D'
            : '/^(\d{4})-(\d{2})-(\d{2})T(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d(?:\.\d{1,6})?)?(?:Z|[+-](?:(?:0\d|1[0-3]):[0-5]\d|14:00))?$/D';

        return preg_match($pattern, $value, $m) === 1 && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
    }

    private function compare(mixed $a, mixed $b, string $type): int
    {
        if ($type === 'datetime') {
            $zone = new DateTimeZone('UTC');
            return new DateTimeImmutable($a, $zone) <=> new DateTimeImmutable($b, $zone);
        }
        if ($type === 'select' && gettype($a) !== gettype($b)) {
            return 1;
        }

        return is_string($a) ? strcmp($a, $b) : ($a <=> $b);
    }

    private function matches(array $group, array $sample, array $fields): bool
    {
        $all = $group['logic'] === 'AND';
        foreach ($group['conditions'] as $node) {
            $hit = isset($node['logic'])
                ? $this->matches($node, $sample, $fields)
                : $this->predicate($node, $sample[$node['field']] ?? null, $fields[$node['field']]['type']);
            if ($hit !== $all) {
                return !$all;
            }
        }

        return $all;
    }

    private function predicate(array $node, mixed $value, string $type): bool
    {
        $op = $node['operator'];
        if ($this->blank($value)) {
            return $op === 'is_empty';
        }
        $rhs = $node['value'] ?? null;

        return match ($op) {
            'is_empty' => false,
            'is_not_empty' => true,
            'eq' => $this->compare($value, $rhs, $type) === 0,
            'neq' => $this->compare($value, $rhs, $type) !== 0,
            'gt' => $this->compare($value, $rhs, $type) > 0,
            'gte' => $this->compare($value, $rhs, $type) >= 0,
            'lt' => $this->compare($value, $rhs, $type) < 0,
            'lte' => $this->compare($value, $rhs, $type) <= 0,
            'between' => $this->compare($value, $rhs[0], $type) >= 0 && $this->compare($value, $rhs[1], $type) <= 0,
            'in' => in_array($value, $rhs, true),
            'not_in' => !in_array($value, $rhs, true),
            'contains' => str_contains($value, $rhs),
            'starts_with' => str_starts_with($value, $rhs),
        };
    }

    private function approval(mixed $steps, mixed $edges, array $roles): array
    {
        $this->items($steps, self::MAX_STEPS, 'approval_route.steps');
        $this->items($edges, self::MAX_STEPS ** 2, 'approval_route.edges', 0);
        $nodes = $graph = $pairs = $unique = [];
        foreach ($steps as $step) {
            $this->shape($step, ['id', 'role'], 'approval_route.steps');
            $id = $step['id'];
            $this->check(is_string($id) && preg_match('/^[A-Za-z0-9_-]{1,64}$/D', $id) === 1
                && !isset($nodes[$id]), 'approval_route.steps', 'Mã bước không hợp lệ hoặc bị trùng.');
            $this->check(is_string($step['role']) && isset($roles[$step['role']]),
                'approval_route.steps', 'Vai trò duyệt không tồn tại trong guard web.');
            $nodes[$id] = $step;
            $graph[$id] = [];
        }
        foreach ($edges as $edge) {
            $this->shape($edge, ['from', 'to'], 'approval_route.edges');
            $from = $edge['from'];
            $to = $edge['to'];
            $this->check(is_string($from) && is_string($to) && isset($nodes[$from], $nodes[$to]),
                'approval_route.edges', 'Cạnh tham chiếu bước không tồn tại.');
            if (!isset($graph[$from][$to])) {
                $graph[$from][$to] = $to;
                $pairs[] = [$from, $to];
                $unique[] = $edge;
            }
        }

        // Kahn của ERP.Core: hàng đợi các đỉnh bậc vào 0, theo thứ tự khai báo.
        $ids = array_column($steps, 'id');
        $order = DependencyGraph::inspect($ids, $pairs)['order'];
        if (count($order) !== count($ids)) {
            $remaining = array_diff($ids, $order);
            $cycle = $this->cycle($graph, $remaining);
            $names = array_map(static fn (string $id): string => $roles[$nodes[$id]['role']], $cycle);
            throw ValidationException::withMessages(['approval_route' => [implode(' -> ', $names)]]);
        }

        return [array_map(static fn (string $id): array => $nodes[$id], $order), $unique];
    }

    /** DFS chỉ trên phần còn lại. Cắt stack từ đỉnh xám để bỏ cả tiền tố và đuôi ngoài vòng. */
    private function cycle(array $graph, array $remaining): array
    {
        $active = array_fill_keys($remaining, true);
        $seen = $positions = $path = [];
        $visit = function (string $id) use (&$visit, &$seen, &$positions, &$path, $graph, $active): array {
            $seen[$id] = true;
            $positions[$id] = count($path);
            $path[] = $id;
            foreach ($graph[$id] as $child) {
                if (!isset($active[$child])) {
                    continue;
                }
                if (isset($positions[$child])) {
                    return [...array_slice($path, $positions[$child]), $child];
                }
                if (!isset($seen[$child]) && ($cycle = $visit($child))) {
                    return $cycle;
                }
            }
            array_pop($path);
            unset($positions[$id]);

            return [];
        };
        foreach ($remaining as $id) {
            if (!isset($seen[$id]) && ($cycle = $visit($id))) {
                return $cycle;
            }
        }

        return [];
    }
}
