<?php

// Phu trach: Duc

namespace Modules\Studio\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class StudioPermissionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['access Studio', 'studio.rollback'] as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }
    }
}
