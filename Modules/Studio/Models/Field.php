<?php

namespace Modules\Studio\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $table = 'studio_field_definitions';

    protected $fillable = [
        'object_type',
        'key',
        'label',
        'type',
        'options',
        'default_value',
        'required',
        'view_roles',
        'edit_roles',
        'is_system',
    ];

    protected $casts = [
        'options' => 'array',
        'view_roles' => 'array',
        'edit_roles' => 'array',
        'required' => 'boolean',
        'is_system' => 'boolean',
    ];

    /**
     * Danh sách các trường hệ thống không được chỉnh sửa.
     */
    public static function systemFields(): array
    {
        return [
            'id',
            'owner_id',
            'is_super_admin',
            'permissions',
            'deleted_at',
        ];
    }

    /**
     * Kiểm tra một trường có phải trường hệ thống không.
     */
    public static function isSystemField(string $key): bool
    {
        return in_array(
            strtolower($key),
            self::systemFields(),
            true
        );
    }
}
