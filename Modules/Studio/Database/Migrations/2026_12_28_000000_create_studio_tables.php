<?php

// Phu trach: Duc

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MF-01
        Schema::create('studio_field_definitions', function (Blueprint $t) {
            $t->id();
            $t->string('object_type', 100);
            $t->string('field_key', 100);
            $t->string('label');
            $t->string('field_type', 30);
            $t->boolean('is_required')->default(false);
            $t->text('default_value')->nullable();
            $t->json('options')->nullable();
            $t->json('view_roles')->nullable();
            $t->json('edit_roles')->nullable();
            $t->string('status', 20)->default('draft');
            $t->timestamps();
            $t->unique(['object_type', 'field_key']);
        });

        Schema::create('studio_field_values', function (Blueprint $t) {
            $t->id();
            $t->string('object_type', 100);
            $t->unsignedBigInteger('record_id');
            $t->string('field_key', 100);
            $t->text('value')->nullable();
            $t->timestamps();
            $t->unique(['object_type', 'record_id', 'field_key']);
        });

        // MF-02
        Schema::create('studio_form_layouts', function (Blueprint $t) {
            $t->id();
            $t->string('object_type', 100)->index();
            $t->json('layout_definition');
            $t->string('status', 20)->default('draft');
            $t->timestamps();
        });

        // MF-03 (Huy xac nhan cot truoc khi merge)
        Schema::create('studio_rules', function (Blueprint $t) {
            $t->id();
            $t->string('object_type', 100)->index();
            $t->string('name');
            $t->json('conditions');
            $t->json('actions');
            $t->json('approval_steps')->nullable();
            $t->string('status', 20)->default('draft');
            $t->timestamps();
        });

        // MF-04, MF-05
        Schema::create('studio_versions', function (Blueprint $t) {
            $t->id();
            $t->string('entity_type', 100);
            $t->unsignedInteger('version_number');
            $t->boolean('is_active')->default(false);
            $t->json('snapshot');
            $t->string('status', 20)->default('draft');
            $t->text('reason')->nullable();
            $t->foreignId('source_version_id')->nullable()->constrained('studio_versions');
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('effective_at')->nullable();
            $t->timestamps();
            $t->unique(['entity_type', 'version_number']);
        });

        // Chong gui lap khi cong bo / khoi phuc
        Schema::create('studio_idempotency_keys', function (Blueprint $t) {
            $t->string('key', 100)->primary();
            $t->string('action', 50);
            $t->foreignId('version_id')->constrained('studio_versions');
            $t->timestamps();
        });

        Schema::create('studio_audit_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('action', 50);
            $t->foreignId('version_id')->nullable()->constrained('studio_versions');
            $t->json('before')->nullable();
            $t->json('after')->nullable();
            $t->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        foreach (['studio_audit_logs', 'studio_idempotency_keys', 'studio_versions', 'studio_rules',
            'studio_form_layouts', 'studio_field_values', 'studio_field_definitions'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
