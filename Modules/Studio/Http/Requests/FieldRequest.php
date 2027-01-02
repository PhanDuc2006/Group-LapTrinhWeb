<?php

namespace Modules\Studio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Studio\Models\Field;

class FieldRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            // Đối tượng
            'object_type' => 'required|string|max:100',

            // Mã trường
            'key' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-Z_][a-zA-Z0-9_]*$/',

                function ($attribute, $value, $fail) {
                    if (Field::isSystemField($value)) {
                        $fail(
                            'Không được sử dụng tên trường hệ thống.'
                        );
                    }
                },
            ],

            // Tên hiển thị
            'label' => 'required|string|max:255',

            // Kiểu dữ liệu
            'type' => 'required|in:string,integer,decimal,boolean,date,select,radio,checkbox',

            // Danh sách lựa chọn
            'options' => 'nullable|required_if:type,select,radio,checkbox|string',

            // Giá trị mặc định
            'default_value' => 'nullable|string',

            // Trường bắt buộc
            'required' => 'nullable|boolean',

            // Quyền xem
            'view_roles' => 'nullable|array',
            'view_roles.*' => 'string|in:employee,admin,manager',

            // Quyền sửa
            'edit_roles' => 'nullable|array',
            'edit_roles.*' => 'string|in:employee,admin,manager',

        ];
    }

    public function messages(): array
    {
        return [

            'object_type.required' =>
                'Vui lòng chọn đối tượng.',

            'key.required' =>
                'Vui lòng nhập mã trường.',

            'key.max' =>
                'Mã trường không được vượt quá 100 ký tự.',

            'key.regex' =>
                'Mã trường chỉ được chứa chữ cái, chữ số và dấu gạch dưới, không được bắt đầu bằng chữ số.',

            'label.required' =>
                'Vui lòng nhập tên hiển thị.',

            'label.max' =>
                'Tên hiển thị không được vượt quá 255 ký tự.',

            'type.required' =>
                'Vui lòng chọn kiểu dữ liệu.',

            'type.in' =>
                'Kiểu dữ liệu không hợp lệ.',

            'options.required_if' =>
                'Vui lòng nhập danh sách các lựa chọn.',

            'required.boolean' =>
                'Giá trị bắt buộc nhập không hợp lệ.',

            'view_roles.array' =>
                'Quyền xem không hợp lệ.',

            'view_roles.*.in' =>
                'Vai trò được xem không hợp lệ.',

            'edit_roles.array' =>
                'Quyền sửa không hợp lệ.',

            'edit_roles.*.in' =>
                'Vai trò được sửa không hợp lệ.',

        ];
    }
}
