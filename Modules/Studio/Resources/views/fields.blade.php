
@extends('studio::app')

@section('title', 'MF-01 - Quản lý trường')
@section('page-title', 'Quản lý trường')

@section('content')

@php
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

<div class="panel">

    <h2>Thêm trường cho phiếu</h2>

    <form action="{{ route('modules.studio.fields.store') }}"
          method="POST">

        @csrf

        <div class="grid">

            {{-- Đối tượng --}}
            <div class="form-group">
                <label>Đối tượng</label>
                <select name="object_type" required>
                    <option value="order">
                        Phiếu đặt hàng
                    </option>
                </select>
            </div>

            {{-- Mã trường --}}
            <div class="form-group">
                <label>Mã trường</label>
                <input type="text"
                       name="key"
                       value="{{ old('key') }}"
                       required>
            </div>

            {{-- Tên hiển thị --}}
            <div class="form-group">
                <label>Tên hiển thị</label>
                <input type="text"
                       name="label"
                       value="{{ old('label') }}"
                       required>
            </div>

            {{-- Kiểu dữ liệu --}}
            <div class="form-group">
                <label>Kiểu</label>

                <select name="type" id="field-type" required>
                    @foreach($types as $value => $name)
                        <option value="{{ $value }}"
                            @selected(old('type', 'string') == $value)>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Giá trị mặc định --}}
            <div class="form-group">
                <label>Giá trị mặc định</label>
                <input type="text"
                       name="default_value"
                       value="{{ old('default_value') }}">
            </div>

            {{-- Quyền xem --}}
            <div class="form-group">
                <label>Ai được xem</label>

                <select name="view_roles[]">
                    <option value="employee">Nhân viên</option>
                    <option value="admin">Quản trị viên</option>
                    <option value="manager">Quản lý</option>
                </select>
            </div>

            {{-- Quyền sửa --}}
            <div class="form-group">
                <label>Ai được sửa</label>

                <select name="edit_roles[]">
                    <option value="employee">Nhân viên</option>
                    <option value="admin">Quản trị viên</option>
                    <option value="manager">Quản lý</option>
                </select>
            </div>

            {{-- Bắt buộc nhập --}}
            <div style="padding-top: 8px;">
                <label>
                    <input type="checkbox"
                           name="required"
                           value="1"
                           @checked(old('required'))>
                    Bắt buộc nhập
                </label>
            </div>

            {{-- Các lựa chọn --}}
            <div class="form-group"
                 id="options-group"
                 style="display: none; grid-column: 1 / -1;">

                <label>Các lựa chọn</label>

                <input type="text"
                       name="options"
                       value="{{ old('options') }}"
                       placeholder="Ví dụ: Thấp, Trung bình, Cao">
            </div>

            {{-- Nút lưu --}}
            <div>
                <button type="submit" class="btn-primary">
                    Lưu nháp
                </button>
            </div>

        </div>

    </form>

</div>

{{-- Danh sách các trường --}}

<div class="panel">

    <h2>Các trường trong bản nháp</h2>

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>Tên</th>
                    <th>Mã</th>
                    <th>Kiểu</th>
                    <th>Bắt buộc</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>

                @forelse($fields ?? [] as $field)

                    <tr>
                        <td>{{ $field->label }}</td>

                        <td>{{ $field->key }}</td>

                        <td>
                            {{ $types[$field->type] ?? $field->type }}
                        </td>

                        <td>
                            {{ $field->required ? 'Có' : 'Không' }}
                        </td>

                        <td>

                            @if(!$field->is_system)

                                <form method="POST"
                                      action="{{ route('modules.studio.fields.destroy', $field) }}"
                                      onsubmit="return confirm('Bạn có chắc muốn bỏ trường này?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            style="width: 100%;">
                                        Bỏ
                                    </button>

                                </form>

                            @else

                                <span>Hệ thống</span>

                            @endif

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5"
                            style="text-align: center; color: #888;">
                            Chưa có trường nào.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<script>
    const fieldType = document.getElementById('field-type');
    const optionsGroup = document.getElementById('options-group');

    function toggleOptions() {
        const hasOptions = [
            'select',
            'radio',
            'checkbox'
        ].includes(fieldType.value);

        optionsGroup.style.display = hasOptions ? 'flex' : 'none';
    }

    fieldType.addEventListener('change', toggleOptions);

    toggleOptions();
</script>

@endsection
