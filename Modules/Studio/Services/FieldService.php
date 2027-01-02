<?php

namespace Modules\Studio\Services;
use Modules\Studio\Models\Field;

class FieldService
{
    // Lấy danh sách các trường
    public function getAllFields()
    {
        return Field::orderBy('created_at', 'desc')->get();
    }

    // Tạo trường mới
    public function createField(array $data): Field
    {
        // Kiểm tra tên trường hệ thống
        if (Field::isSystemField($data['key'])) {
            throw new \InvalidArgumentException(
                'Không được sử dụng tên trường hệ thống.'
            );
        }

        // Kiểm tra mã trường trùng lặp
        $exists = Field::where(
            'object_type',
            $data['object_type']
        )
        ->where('key', $data['key'])
        ->exists();

        if ($exists) {
            throw new \InvalidArgumentException(
                'Mã trường đã tồn tại.'
            );
        }

        // Trường do người dùng tạo
        $data['is_system'] = false;

        return Field::create($data);
    }

    // Cập nhật trường
    public function updateField(Field $field, array $data): Field
    {
        // Không cho phép chỉnh sửa trường hệ thống
        if ($field->is_system || Field::isSystemField($field->key)) {
            throw new \InvalidArgumentException(
                'Không thể chỉnh sửa trường hệ thống.'
            );
        }

        // Kiểm tra mã trường mới
        if (isset($data['key']) && Field::isSystemField($data['key'])) {
            throw new \InvalidArgumentException(
                'Không được sử dụng tên trường hệ thống.'
            );
        }

        // Kiểm tra trùng mã với trường khác
        $exists = Field::where(
            'object_type',
            $data['object_type'] ?? $field->object_type
        )
        ->where('key', $data['key'] ?? $field->key)
        ->where('id', '!=', $field->id)
        ->exists();

        if ($exists) {
            throw new \InvalidArgumentException(
                'Mã trường đã tồn tại.'
            );
        }

        $field->update($data);

        return $field;
    }

    // Xóa trường
    public function deleteField(Field $field): bool
    {
        // Không cho phép xóa trường hệ thống
        if ($field->is_system || Field::isSystemField($field->key)) {
            throw new \InvalidArgumentException(
                'Không thể xóa trường hệ thống.'
            );
        }

        return $field->delete();
    }
}
