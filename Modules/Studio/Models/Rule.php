<?php

declare(strict_types=1);

namespace Modules\Studio\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

final class Rule extends Model
{
    public const ENTITY = 'SampleOrder';
    public const DRAFT = 'draft';
    public const PUBLISHED = 'published';
    public const DEFAULT_PRIORITY = 100;

    protected $table = 'studio_rules';

    protected $fillable = ['name', 'conditions', 'actions', 'approval_steps'];

    protected function casts(): array
    {
        return [
            'conditions' => 'array',
            'actions' => 'array',
            'approval_steps' => 'array',
            'priority_order' => 'integer',
        ];
    }

    /** Bản cũ lưu thứ tự trong JSON, không truy vấn cột chưa migrate. */
    public function setDefinition(string $name, int $priority, array $dsl, array $orderedSteps): void
    {
        $when = $dsl['when'];
        if (Schema::hasColumn($this->getTable(), 'priority_order')) {
            $this->priority_order = $priority;
        } else {
            $when['priority_order'] = $priority;
        }

        $this->object_type = self::ENTITY;
        $this->status = self::DRAFT;
        $this->name = $name;
        $this->conditions = $when;
        $this->actions = $dsl['actions'];
        $this->approval_steps = $orderedSteps ?: null;
    }

    /** Trả đúng DSL v1, không trộn metadata lưu trữ vào cây điều kiện. */
    public function definition(): array
    {
        $when = $this->conditions;
        $priority = $when['priority_order'] ?? $this->priority_order ?? self::DEFAULT_PRIORITY;
        unset($when['priority_order']);

        return [
            'id' => (int) $this->getKey(),
            'name' => $this->name,
            'priority_order' => (int) $priority,
            'dsl' => [
                'version' => 1,
                'entity' => $this->object_type,
                'when' => $when,
                'actions' => $this->actions,
            ],
        ];
    }
}
