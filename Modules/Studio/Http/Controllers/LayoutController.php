<?php

namespace Modules\Studio\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Studio\Models\Field;
use Modules\Studio\Models\Layout;

class LayoutController extends Controller
{
    public function index()
    {
        $fields = Field::all();
        $layout = Layout::first();

        return view('studio::layout', compact('fields', 'layout'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'object_type' => 'required|string|max:100',
            'layout_data' => 'nullable|json',
        ]);

        $layoutData = json_decode(
            $validated['layout_data'] ?? '[]',
            true
        );

        Layout::updateOrCreate(
            ['object_type' => $validated['object_type']],
            [
                'name' => $validated['name'],
                'layout_data' => $layoutData,
            ]
        );

        return redirect()
            ->route('modules.studio.layout.index')
            ->with('success', 'Lưu bố cục thành công!');
    }
}