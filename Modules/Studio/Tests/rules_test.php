<?php

declare(strict_types=1);

/**
 * Tại thư mục gốc: php Modules/Studio/Tests/rules_test.php
 * Chạy trực tiếp như tests/Training/verify.php. Chỉ dùng SQLite :memory:,
 * không nạp provider đang viết dở, không đổi route/migration hay dữ liệu thật.
 * Thêm --integrated để kiểm tra provider, bảng và route thật trên DB test đã migrate.
 */
use App\Models\User;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\LoadConfiguration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Modules\Studio\Http\Controllers\RuleController;
use Modules\Studio\Http\Requests\RuleRequest;
use Modules\Studio\Models\Rule;
use Modules\Studio\Services\RuleService;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__, 3);
require $root.'/vendor/autoload.php';
$integrated = in_array('--integrated', $argv, true);
if (!$integrated && !extension_loaded('pdo_sqlite')) {
    fwrite(STDERR, "Cần pdo_sqlite cho test độc lập. Hoặc dùng --integrated trên DB test đã migrate.\n");
    exit(1);
}
if ($integrated && !class_exists(\Modules\Studio\Providers\ModuleServiceProvider::class)) {
    throw new RuntimeException('Chưa có Studio ModuleServiceProvider. Bỏ --integrated để chạy độc lập.');
}

$app = $integrated ? require $root.'/bootstrap/app.php'
    : Application::configure(basePath: $root)->withProviders([], false)
        ->withMiddleware()->withExceptions()->create();
$app->instance('request', Request::create('http://localhost'));
$app->afterBootstrapping(LoadConfiguration::class, static function (Application $app) use ($integrated): void {
    if ($integrated && !$app->environment('testing')) {
        throw new RuntimeException('Chỉ chạy --integrated với APP_ENV=testing và DB test riêng.');
    }
    $app->instance('env', 'testing');
    $config = $app['config'];
    $config->set([
        'app.key' => 'base64:'.base64_encode(random_bytes(32)),
        'app.debug' => false, 'session.driver' => 'array', 'cache.default' => 'array',
        'queue.default' => 'null',
    ]);
    if (!$integrated) {
        $config->set('app.providers', Illuminate\Support\ServiceProvider::defaultProviders()->toArray());
        $config->set('database.default', 'mf03');
        $config->set('database.connections', ['mf03' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
    }
});

$kernel = $app->make(Kernel::class);
$kernel->bootstrap();
config(['permission.cache.store' => 'array']);
Http::preventStrayRequests();
if (!$integrated) {
    if (DB::connection()->getDriverName() !== 'sqlite' || DB::connection()->getDatabaseName() !== ':memory:') {
        throw new RuntimeException('Từ chối tạo fixture ngoài RAM.');
    }
    foreach (['users', 'system_modules', 'permission_tables'] as $table) {
        $file = glob($root.'/database/migrations/*_create_'.$table.'_table.php')
            ?: glob($root.'/database/migrations/*_create_'.$table.'.php');
        (require $file[0])->up();
    }
    Schema::create('studio_field_definitions', static function (Blueprint $t): void {
        $t->id();
        foreach (['object_type', 'field_key', 'field_type', 'label', 'status'] as $column) {
            $t->string($column);
        }
        $t->json('options')->nullable();
        $t->unique(['object_type', 'field_key']);
    });
    Schema::create('studio_rules', static function (Blueprint $t): void {
        $t->id();
        $t->string('object_type');
        $t->string('name');
        $t->json('conditions');
        $t->json('actions');
        $t->json('approval_steps')->nullable();
        $t->string('status');
        $t->timestamps();
    });

    View::addNamespace('studio', dirname(__DIR__).'/Resources/views');
    // Route fixture chỉ tồn tại trong process CLI độc lập này.
    Route::middleware(['web', 'auth', 'can:access Studio'])->prefix('modules/studio')->name('modules.studio.')->group(static function (): void {
        Route::get('rules', [RuleController::class, 'index'])->name('rules.index');
        Route::post('rules', [RuleController::class, 'store'])->name('rules.store');
        Route::post('rules/simulate', [RuleController::class, 'simulate'])->name('rules.simulate');
        Route::put('rules/{rule}', [RuleController::class, 'update'])->whereNumber('rule')->name('rules.update');
        Route::delete('rules/{rule}', [RuleController::class, 'destroy'])->whereNumber('rule')->name('rules.destroy');
    });
    Route::getRoutes()->refreshNameLookups();
}

$count = 0;
$check = static function (bool $ok, string $name) use (&$count): void {
    if (!$ok) {
        throw new RuntimeException("FAIL: $name");
    }
    $count++;
};
foreach (['index', 'store', 'update', 'destroy', 'simulate'] as $method) {
    $route = Route::getRoutes()->getByName('modules.studio.rules.'.$method);
    $check($route?->getActionName() === RuleController::class.'@'.$method, 'Route rules.'.$method);
}
$check(Schema::hasColumns('studio_rules', ['id','object_type','name','conditions','actions','approval_steps','status','created_at','updated_at']), 'Schema Rule');
$check(Schema::hasColumns('studio_field_definitions', ['field_key','field_type','object_type','label','status','options']), 'Schema Field');

DB::beginTransaction();
try {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    $tag = bin2hex(random_bytes(6));
    $makeUser = static fn (string $id): User => User::create([
        'name' => 'MF03 fixture', 'email' => $id.'-'.$tag.'@example.invalid',
        'password' => bin2hex(random_bytes(24)),
    ]);
    $owner = $makeUser('allowed');
    $denied = $makeUser('denied');
    Permission::findOrCreate(RuleRequest::PERMISSION, 'web');
    $owner->givePermissionTo(RuleRequest::PERMISSION);
    foreach (['manager', 'accountant', 'director'] as $role) {
        Role::findOrCreate($role, 'web');
    }
    $service = app(RuleService::class);
    if (!DB::table('studio_field_definitions')->where('object_type', Rule::ENTITY)->exists()) {
        $check(isset($service->fields()['delivery_note']), 'Metadata mẫu khi chưa seed');
    }
    $baseFields = ['priority' => 'integer', 'delivery_note' => 'string'];
    $custom = ['flag' => 'boolean', 'due' => 'date', 'stamp' => 'datetime', 'amount' => 'decimal',
        'choice' => 'select', 'detail' => 'text', 'old' => 'string'];
    foreach ($baseFields + $custom as $key => $type) {
        $name = isset($custom[$key]) ? 't_'.$tag.'_'.$key : $key;
        $identity = ['object_type' => Rule::ENTITY, 'field_key' => $name];
        if (!DB::table('studio_field_definitions')->where($identity)->exists()) {
            DB::table('studio_field_definitions')->insert($identity + [
                'field_type' => $type, 'label' => $name,
                'status' => $key === 'old' ? 'deprecated' : 'draft',
                'options' => $type === 'select' ? '["A","B"]' : null,
            ]);
        }
    }
    $field = static fn (string $key): string => 't_'.$tag.'_'.$key;
    $url = '/modules/studio/rules';
    $call = static function (string $method, string $suffix, array $body, int $expected, ?User $actor = null)
        use ($kernel, $url, $owner, $check): mixed {
        Auth::forgetGuards();
        Auth::guard('web')->setUser($actor ?? $owner);
        $req = Request::create('http://localhost'.$url.$suffix, $method, [], [], [],
            ['HTTP_ACCEPT' => 'application/json', 'CONTENT_TYPE' => 'application/json'],
            json_encode($body, JSON_THROW_ON_ERROR));
        $response = $kernel->handle($req);
        $raw = (string) $response->getContent();
        $check($response->getStatusCode() === $expected,
            "$method $suffix: HTTP ".$response->getStatusCode()." thay vì $expected. ".substr($raw, 0, 360));

        return $method === 'GET' ? $raw : ($raw === '' ? [] : json_decode($raw, true, 32, JSON_THROW_ON_ERROR));
    };

    $leaf = ['field' => 'priority', 'operator' => 'eq', 'value' => 1];
    $group = static fn (array $nodes): array => ['logic' => 'AND', 'conditions' => $nodes];
    $require = ['type' => 'require_field', 'field' => 'delivery_note'];
    $route = ['type' => 'require_approval', 'steps' => [['id'=>'s1','role'=>'manager']], 'edges' => []];
    $input = ['name' => 'MF03 '.$tag, 'priority_order' => 20, 'dsl' => [
        'version' => 1, 'entity' => Rule::ENTITY, 'when' => $group([$leaf]), 'actions' => [$require, $route],
    ]];
    $ok = ['priority' => 1, 'delivery_note' => 'Giao trước 10 giờ'];
    $sim = static fn (array $rule, array $record): array => $call('POST', '/simulate', $rule + ['sample' => $record], 200);

    $a = $call('POST', '', $input, 201)['rule'];
    $b = $call('POST', '', array_replace($input, ['name'=>'B '.$tag, 'priority_order'=>10]), 201)['rule'];
    $c = $call('POST', '', array_replace($input, ['name'=>'C '.$tag, 'priority_order'=>10]), 201)['rule'];
    $ids = [$b['id'], $c['id'], $a['id']];
    $stored = array_values(array_filter($service->drafts(), static fn (array $r): bool => in_array($r['id'], $ids, true)));
    $check(array_column($stored,'id') === $ids, 'Thứ tự priority_order, id sau khi đọc DB');
    $run = static fn (array $rows): array => $service->run($rows, $ok, $service->fields(), $service->roles());
    $check($run($stored) === $run(array_reverse($stored)) && array_column($run($stored)['matched_rules'],'id') === $ids, 'Deterministic');
    $check(Rule::findOrFail($a['id'])->approval_steps[0]['role'] === 'manager', 'Lưu tuyến duyệt');
    $check(str_contains($call('GET','',[],200), 'id="mf03"'), 'Blade hiển thị cả khi layout rỗng');
    $check(str_contains($call('GET','?asset=js',[],200), 'function showResult'), 'JavaScript cùng origin');
    $check(str_contains($call('GET','?asset=css',[],200), '#mf03'), 'CSS cùng origin');
    echo "1. Lưu, sắp xếp, hiển thị: OK\n";

    $invalid = static function (array $rule) use ($call, $ok): void {
        $call('POST', '', $rule, 422);
        $call('POST', '/simulate', $rule + ['sample'=>$ok], 422);
    };
    $replace = static function (array $node) use ($input, $group): array {
        $data = $input;
        $data['dsl']['when'] = $group([$node]);
        return $data;
    };
    foreach ([['operator'=>'unknown'], ['operator'=>'contains'], ['value'=>'1'], ['value'=>true],
        ['operator'=>'between','value'=>[3,1]], ['operator'=>'in','value'=>[1,'2']],
        ['operator'=>'in','value'=>[]], ['extra'=>1]] as $changes) {
        $invalid($replace(array_replace($leaf,$changes)));
    }
    $wrong = $call('POST', '/simulate', $input + ['sample'=>['priority'=>'1']], 422);
    $check(isset($wrong['validation_errors']['sample.priority']), 'Dữ liệu thử sai kiểu');
    foreach (['priority'=>0, $field('flag')=>false] as $key=>$v) {
        $test = $replace(['field'=>$key, 'operator'=>'is_not_empty']);
        $check(count($sim($test, [$key=>$v])['matched_rules']) === 1, '0 và false có giá trị');
    }
    foreach ([null,'   ',[]] as $empty) {
        $check(!$sim($input, ['priority'=>1,'delivery_note'=>$empty])['passed'], 'Quy ước rỗng');
    }
    foreach ([
        ['priority','eq',1,1], ['priority','neq',2,1], ['priority','gt',0,1],
        ['priority','gte',1,1], ['priority','lt',2,1], ['priority','lte',1,1],
        ['priority','in',[1,2],1], ['priority','not_in',[2,3],1],
        [$field('due'),'between',['2027-01-01','2027-01-31'],'2027-01-31'],
        [$field('stamp'),'eq','2027-01-01T03:00:00Z','2027-01-01T10:00:00+07:00'],
        [$field('detail'),'contains','giờ','Trước 10 giờ'], ['delivery_note','starts_with','Giao','Giao gấp'],
        [$field('amount'),'between',[1.5,3.2],1.5], [$field('choice'),'in',['A','B'],'A'],
        ['delivery_note','is_empty',null,''],
    ] as [$key,$operator,$value,$record]) {
        $test = $replace(['field'=>$key, 'operator'=>$operator, 'value'=>$value]);
        $check(count($sim($test, [$key=>$record])['matched_rules']) === 1, $operator);
    }
    $invalid($replace(['field'=>$field('due'), 'operator'=>'eq','value'=>'2027-02-29']));
    $invalid($replace(['field'=>$field('choice'), 'operator'=>'eq','value'=>'Z']));
    $invalid(array_replace($input, ['priority_order' => '20']));
    $test = $input;
    $test['dsl']['when']['logic'] = 'XOR';
    $invalid($test);
    $test = $input;
    $test['dsl']['entity'] = 'OtherEntity';
    $invalid($test);
    $test = $input;
    $test['dsl']['actions'][0]['unexpected'] = true;
    $invalid($test);
    echo "2. Toán tử, kiểu dữ liệu và giá trị rỗng: OK\n";

    $invalid($replace($group([$group([$leaf])])));
    $invalid($replace($group(array_fill(0,21,$leaf))));
    $test = $input;
    $test['dsl']['when'] = $group([$group(array_fill(0,11,$leaf)), $group(array_fill(0,10,$leaf))]);
    $invalid($test);
    $test['dsl']['when'] = $group([$leaf, ['logic'=>'OR', 'conditions'=>[array_replace($leaf,['value'=>2]),$leaf]]]);
    $check(count($sim($test, $ok)['matched_rules']) === 1, 'AND và OR hai tầng');
    foreach ([$field('missing'), $field('old')] as $bad) {
        $invalid($replace(array_replace($leaf,['field'=>$bad])));
        $test = $input;
        $test['dsl']['actions'][0]['field'] = $bad;
        $invalid($test);
    }
    $test = $input;
    $test['dsl']['actions'][] = ['type'=>'set_readonly','field'=>'delivery_note'];
    $invalid($test);
    $test['dsl']['actions'][2]['field'] = 'priority';
    $check($sim($test,$ok)['readonly_fields'] === ['priority'], 'Khóa chỉ đọc');
    $test['dsl']['actions'][] = ['type'=>'unknown'];
    $invalid($test);
    echo "3. Giới hạn, vòng đời và xung đột hành động: OK\n";

    $test = $input;
    $test['dsl']['actions'][1]['steps'] = [
        ['id'=>'s1','role'=>'manager'], ['id'=>'s2','role'=>'accountant'], ['id'=>'s3','role'=>'director'],
    ];
    $edge = static fn (string $a, string $b): array => ['from'=>$a,'to'=>$b];
    $test['dsl']['actions'][1]['edges'] = [$edge('s2','s1'),$edge('s2','s1'),$edge('s1','s3')];
    $check(array_column($sim($test,$ok)['approval_steps'],'id') === ['s2','s1','s3'], 'Kahn, cạnh trùng');
    $saved = $call('PUT', '/'.$a['id'], $test, 200)['rule'];
    $check(count($saved['dsl']['actions'][1]['edges']) === 2, 'Loại cạnh trùng trước khi lưu');
    $before = Rule::count();
    foreach ([
        [[$edge('s1','s2'),$edge('s2','s3'),$edge('s2','s1')], 'Quản lý -> Kế toán -> Quản lý'],
        [[$edge('s1','s1')], 'Quản lý -> Quản lý'],
    ] as [$edges, $expected]) {
        $test['dsl']['actions'][1]['edges'] = $edges;
        $error = $call('POST','',$test,422);
        $check($error['message'] === 'Tuyến duyệt bị vòng lặp' && $error['errors']['approval_route'] === [$expected], 'DFS trích đúng đường vòng');
        $call('POST','/simulate',$test + ['sample'=>$ok],422);
        $call('PUT','/'.$a['id'],$test,422);
    }
    $check(Rule::count() === $before && Rule::findOrFail($a['id'])->definition()['dsl'] == $saved['dsl'], 'Không ghi cấu hình vòng lặp');
    $test['dsl']['actions'][1]['edges'] = [$edge('s1','absent')];
    $invalid($test);
    $test = $input;
    $test['dsl']['actions'][1]['steps'][] = ['id'=>'s1','role'=>'director'];
    $invalid($test);
    $test = $input;
    $test['dsl']['actions'][1]['steps'][0]['role'] = 'unknown_'.$tag;
    $invalid($test);
    $test['dsl']['actions'][1]['steps'] = array_map(static fn (int $n): array => ['id'=>'s'.$n,'role'=>'manager'], range(1,21));
    $invalid($test);
    echo "4. Kahn, DFS, tự trỏ, vai trò và giới hạn bước: OK\n";

    $snapshot = static fn (): array => Rule::query()->orderBy('id')->get()->map(static fn (Rule $r): array => $r->getAttributes())->all();
    $before = $snapshot();
    $watch = false;
    $writes = [];
    DB::listen(static function (QueryExecuted $query) use (&$watch, &$writes): void {
        if ($watch && preg_match('/^\s*(insert|update|delete|merge|replace|truncate|alter|drop|create)\b/i', $query->sql, $m)) {
            $writes[] = $m[1];
        }
    });
    $watch = true;
    $success = $sim($input,$ok);
    $fail = $sim($input,['priority'=>1,'delivery_note'=>'']);
    $skip = $sim($input,['priority'=>2]);
    if (!$integrated) {
        $preview = $sim($input + ['include_drafts' => true, 'editing_id' => $a['id']], $ok);
        $check(array_column($preview['matched_rules'], 'id') === $ids, 'Thay bản nháp đang sửa, không tính trùng');
        $check(count($preview['approval_steps']) === 3, 'Mô phỏng thay đổi chưa lưu');
    }
    $watch = false;
    $check($success['passed'] && !$success['validation_errors'] && $success['approval_steps'][0]['role'] === 'manager', 'Ca hợp lệ');
    $check(!$fail['passed'] && $fail['missing_required_fields'] === ['delivery_note'] && count($fail['approval_steps']) === 1, 'Ca lỗi');
    $check($skip['passed'] && !$skip['matched_rules'] && !$skip['approval_steps'], 'Điều kiện không khớp');
    $check($writes === [] && $snapshot() === $before, 'Không có câu lệnh ghi khi mô phỏng');
    echo "5. Mô phỏng đúng, không ghi DB: OK\n";

    foreach ([['GET',''],['POST',''],['POST','/simulate'],['PUT','/'.$a['id']],['DELETE','/'.$a['id']]] as [$verb,$path]) {
        $call($verb, $path, [], 403, $denied);
    }
    $check($snapshot() === $before, 'Không thay đổi dữ liệu khi vượt quyền');
    $call('DELETE','/'.$c['id'],[],204);
    $check(!Rule::find($c['id']), 'Xóa bản nháp');
    $call('DELETE','/'.$c['id'],[],404);
    echo "6. ACL và xóa nháp: OK\n";

    $empty = $service->run([],[],[],[]);
    $check($empty['passed'] && !$empty['matched_rules'] && !$empty['missing_required_fields'], 'Không có quy tắc');
    $check($service->evaluate('OtherEntity',[]) === $empty, 'Đối tượng chưa cấu hình');
    if (!$integrated) {
        $check($service->evaluate('SampleOrder',['priority'=>1]) === $empty, 'ERP không dùng bản nháp');
        Rule::whereKey($b['id'])->update(['status'=>Rule::PUBLISHED]);
        $check(!$service->evaluate('SampleOrder',['priority'=>1])['passed'], 'ERP dùng cùng bộ đánh giá');
        $call('DELETE','/'.$b['id'],[],404);
        $call('PUT','/'.$b['id'],$input,404);
        DB::table('system_modules')->insert(['code'=>'Studio','label'=>'Studio','enabled'=>false]);
        $check($service->evaluate('SampleOrder',['priority'=>1]) === $empty, 'Tắt Studio ở DB');
    }
    config(['studio.enabled'=>false]);
    $check($service->simulate($input + ['sample'=>[]]) === $empty, 'Studio tắt trả kết quả mặc định');
    echo "7. Không cấu hình hoặc Studio tắt: OK\n";
} finally {
    DB::rollBack();
    app(PermissionRegistrar::class)->forgetCachedPermissions();
}
echo "PASS: $count kiểm tra (".DB::connection()->getDriverName()."). Đã rollback fixture.\n";
