<?php

namespace Modules\Studio\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Studio\Http\Requests\FieldRequest;
use Modules\Studio\Services\FieldService;
use Modules\Studio\Models\Field;
use InvalidArgumentException;

class FieldController extends Controller
{
    protected FieldService $fieldService;

    public function __construct(FieldService $fieldService)
    {
        $this->fieldService = $fieldService;
    }

    /**
     * Hiển thị danh sách trường dữ liệu.
     */
    public function index()
    {
        $fields = $this->fieldService
            ->getAllFields()
            ->where('object_type', 'order');

        return view('studio::fields', compact('fields'));
    }

    /**
     * Thêm trường dữ liệu mới.
     */
    public function store(FieldRequest $request)
    {
        $validated = $request->validated();

        // Kiểm tra mã trường đã tồn tại
        $exists = Field::where(
            'object_type',
            $validated['object_type']
        )
        ->where('key', $validated['key'])
        ->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'key' => 'Mã trường đã tồn tại.'
                ])
                ->withInput();
        }

        // Chuyển danh sách lựa chọn thành mảng
        $validated['options'] = !empty($validated['options'])
            ? array_values(array_filter(
                array_map(
                    'trim',
                    explode(',', $validated['options'])
                ),
                fn ($value) => $value !== ''
            ))
            : null;

        // Xử lý các giá trị mặc định
        $validated['default_value'] =
            $validated['default_value'] ?? null;

        $validated['required'] =
            $request->boolean('required');

        $validated['view_roles'] =
            $validated['view_roles'] ?? [];

        $validated['edit_roles'] =
            $validated['edit_roles'] ?? [];

        try {

            $this->fieldService->createField($validated);

            return redirect()
                ->route('modules.studio.fields.index')
                ->with('success', 'Lưu nháp thành công!');

        } catch (InvalidArgumentException $e) {

            return back()
                ->withErrors([
                    'key' => $e->getMessage()
                ])
                ->withInput();

        }
    }

    /**
     * Xóa trường dữ liệu.
     */
    public function destroy(Field $field)
    {
        if ($field->object_type !== 'order') {
            abort(404);
        }

        try {

            $this->fieldService->deleteField($field);

            return redirect()
                ->route('modules.studio.fields.index')
                ->with('success', 'Đã bỏ trường thành công!');

        } catch (InvalidArgumentException $e) {

            return back()
                ->withErrors([
                    'field' => $e->getMessage()
                ]);

        }
    }
}
