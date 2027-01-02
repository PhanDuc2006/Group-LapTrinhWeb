
@extends('studio::app')

@section('title', 'MF-02 - Thiết kế bố cục')
@section('page-title', 'Thiết kế bố cục biểu mẫu')

@section('content')

<style>
    .layout-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        align-items: start;
    }

    .field-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px;
        margin-bottom: 8px;
        background: #fafafa;
        border: 1px solid #e5e5eb;
        border-radius: 5px;
    }

    .field-hidden {
        opacity: 0.4;
    }

    .field-item button {
        padding: 6px 10px;
    }

    .field-actions {
        display: flex;
        gap: 5px;
    }

    .preview-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .preview-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .required-mark {
        color: red;
    }

    @media (max-width: 900px) {
        .layout-container {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $savedLayout = ($layout->object_type ?? '') === 'order'
        ? ($layout->layout_data ?? [])
        : [];

    $savedFields = collect($savedLayout)->keyBy('key');

    $orderedFields = collect($fields ?? [])
        ->where('object_type', 'order')
        ->sortBy(function ($field) use ($savedFields) {
            return $savedFields->get($field->key)['order']
                ?? PHP_INT_MAX;
        });

    $types = [
        'string' => 'Chữ ngắn',
        'integer' => 'Số nguyên',
        'decimal' => 'Số thập phân',
        'boolean' => 'Đúng/Sai',
        'date' => 'Ngày tháng',
        'select' => 'Danh sách chọn',
        'radio' => 'Chọn một',
        'checkbox' => 'Chọn nhiều',
    ];
@endphp

<div class="layout-container">

    {{-- PHẦN 1: THIẾT KẾ BỐ CỤC --}}

    <div class="panel">

        <h2>Thông tin bố cục</h2>

        <form method="POST"
              action="{{ route('modules.studio.layout.store') }}"
              onsubmit="saveLayout()">

            @csrf

            <div class="grid">

                {{-- Tên bố cục --}}

                <div class="form-group">
                    <label>Tên bố cục</label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', ($layout->object_type ?? '') === 'order' ? $layout->name : 'Phiếu đặt hàng') }}"
                           required>
                </div>

                {{-- Đối tượng --}}

                <div class="form-group">
                    <label>Đối tượng</label>

                    <select name="object_type">
                        <option value="order">
                            Phiếu đặt hàng
                        </option>
                    </select>
                </div>

            </div>

            <h2 style="margin-top: 24px;">
                Danh sách trường
            </h2>

            <div id="field-list">

                @forelse($orderedFields as $field)

                    @php
                        $hidden = $savedFields
                            ->get($field->key)['hidden'] ?? false;
                    @endphp

                    <div class="field-item {{ $hidden ? 'field-hidden' : '' }}"
                         data-key="{{ $field->key }}"
                         data-label="{{ $field->label }}"
                         data-type="{{ $field->type }}"
                         data-default="{{ $field->default_value }}"
                         data-options="{{ json_encode($field->options ?? []) }}"
                         data-required="{{ $field->required ? 'true' : 'false' }}"
                         data-hidden="{{ $hidden ? 'true' : 'false' }}">

                        <div>

                            <strong>
                                {{ $field->label }}
                            </strong>

                            <div style="color: #888; font-size: 12px;">
                                {{ $types[$field->type] ?? $field->type }}
                            </div>

                        </div>

                        <div class="field-actions">

                            {{-- Di chuyển lên --}}

                            <button type="button"
                                    onclick="moveUp(this)"
                                    title="Di chuyển lên">
                                ↑
                            </button>

                            {{-- Di chuyển xuống --}}

                            <button type="button"
                                    onclick="moveDown(this)"
                                    title="Di chuyển xuống">
                                ↓
                            </button>

                            {{-- Ẩn hoặc hiện trường --}}

                            <button type="button"
                                    onclick="toggleField(this)">
                                {{ $hidden ? 'Hiện' : 'Ẩn' }}
                            </button>

                        </div>

                    </div>

                @empty

                    <p style="color: #888;">
                        Chưa có trường dữ liệu.
                        Hãy tạo trường trong Tab 1.
                    </p>

                @endforelse

            </div>

            {{-- Dữ liệu bố cục --}}

            <input type="hidden"
                   name="layout_data"
                   id="layout-data">

            {{-- Nút lưu bố cục --}}

            <button type="submit"
                    class="btn-primary"
                    style="margin-top: 15px;">
                Lưu bố cục
            </button>

        </form>

    </div>

    {{-- PHẦN 2: XEM TRƯỚC BIỂU MẪU --}}

    <div class="panel">

        <h2>Xem trước biểu mẫu</h2>

        <h3>Phiếu đặt hàng</h3>

        <div class="preview-grid"
             id="preview-fields">
        </div>

        <button type="button"
                class="btn-primary"
                style="margin-top: 18px; width: 50%;"
                onclick="alert('Đây chỉ là bản xem trước biểu mẫu.')">
            Lưu phiếu
        </button>

        <p style="font-size: 12px; color: #888;">
            Đây là bản xem trước, không lưu dữ liệu đơn hàng.
        </p>

    </div>

</div>

<script>

    // Di chuyển trường lên trên

    function moveUp(button) {

        const item = button.closest('.field-item');

        if (item.previousElementSibling) {

            item.parentNode.insertBefore(
                item,
                item.previousElementSibling
            );

        }

        updatePreview();
    }


    // Di chuyển trường xuống dưới

    function moveDown(button) {

        const item = button.closest('.field-item');

        if (item.nextElementSibling) {

            item.parentNode.insertBefore(
                item.nextElementSibling,
                item
            );

        }

        updatePreview();
    }


    // Ẩn hoặc hiện trường

    function toggleField(button) {

        const item = button.closest('.field-item');

        const hidden = item.dataset.hidden !== 'true';

        item.dataset.hidden = hidden ? 'true' : 'false';

        item.classList.toggle('field-hidden', hidden);

        button.textContent = hidden ? 'Hiện' : 'Ẩn';

        updatePreview();
    }


    // Cập nhật giao diện xem trước

    function updatePreview() {

        const preview = document.getElementById('preview-fields');

        preview.innerHTML = '';

        document.querySelectorAll('.field-item').forEach(item => {

            // Bỏ qua trường đang bị ẩn

            if (item.dataset.hidden === 'true') {
                return;
            }

            const type = item.dataset.type;
            const label = item.dataset.label;
            const defaultValue = item.dataset.default;

            let options = [];

            try {

                const parsed = JSON.parse(
                    item.dataset.options || '[]'
                );

                options = Array.isArray(parsed) ? parsed : [];

            } catch (error) {

                options = [];

            }

            const wrapper = document.createElement('div');

            wrapper.className = 'preview-field';

            const title = document.createElement('label');

            title.textContent = label;


            // Đánh dấu trường bắt buộc

            if (item.dataset.required === 'true') {

                const mark = document.createElement('span');

                mark.className = 'required-mark';

                mark.textContent = ' *';

                title.appendChild(mark);

            }

            wrapper.appendChild(title);


            // Kiểu danh sách chọn hoặc đúng/sai

            if (type === 'select' || type === 'boolean') {

                const select = document.createElement('select');

                const values = type === 'boolean'
                    ? ['Có', 'Không']
                    : options;

                values.forEach(value => {

                    const option = document.createElement('option');

                    option.value = value;

                    option.textContent = value;

                    option.selected = String(value) === defaultValue;

                    select.appendChild(option);

                });

                wrapper.appendChild(select);


            // Kiểu radio hoặc checkbox

            } else if (type === 'radio' || type === 'checkbox') {

                options.forEach(value => {

                    const optionLabel = document.createElement('label');

                    const input = document.createElement('input');

                    input.type = type;

                    input.name = 'preview_' + item.dataset.key;

                    input.value = value;

                    input.checked = String(value) === defaultValue;

                    optionLabel.appendChild(input);

                    optionLabel.appendChild(
                        document.createTextNode(' ' + value)
                    );

                    wrapper.appendChild(optionLabel);

                });


            // Các kiểu dữ liệu còn lại

            } else {

                const input = document.createElement('input');

                if (type === 'integer') {

                    input.type = 'number';

                    input.step = '1';

                } else if (type === 'decimal') {

                    input.type = 'number';

                    input.step = 'any';

                } else if (type === 'date') {

                    input.type = 'date';

                } else {

                    input.type = 'text';

                }

                input.value = defaultValue || '';

                wrapper.appendChild(input);

            }

            preview.appendChild(wrapper);

        });


        // Thông báo khi không có trường hiển thị

        if (!preview.children.length) {

            const message = document.createElement('p');

            message.textContent = 'Chưa có trường hiển thị.';

            message.style.color = '#888';

            preview.appendChild(message);

        }

    }


    // Chuẩn bị dữ liệu trước khi lưu bố cục

    function saveLayout() {

        const fields = [];

        document.querySelectorAll('.field-item')
            .forEach((item, index) => {

                fields.push({

                    key: item.dataset.key,

                    label: item.dataset.label,

                    type: item.dataset.type,

                    order: index,

                    hidden: item.dataset.hidden === 'true'

                });

            });

        document.getElementById('layout-data').value =
            JSON.stringify(fields);

    }


    // Hiển thị bản xem trước khi tải trang

    updatePreview();

</script>

@endsection
