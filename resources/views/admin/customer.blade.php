@extends('admin_layout')

@section('admin_content')
    <h1>Cập nhật khách hàng</h1>
    @include('elements.feedback')
    <form method="post" action="{{ route('admin.customers.update', $customer) }}">
        @csrf
        @method('PATCH')
        @foreach (['name' => ['Họ tên', 'text'], 'email' => ['Email', 'email'], 'phone' => ['Điện thoại', 'tel']] as $field => [$label, $type])
            <div class="form-group"><label for="{{ $field }}">{{ $label }}</label>
                <input class="form-control" id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $customer->{$field}) }}" @required($field !== 'phone')>
            </div>
        @endforeach
        <div class="form-group"><label for="active">Trạng thái</label>
            <select class="form-control" id="active" name="active">
                <option value="1" @selected(old('active', $customer->active))>Hoạt động</option>
                <option value="0" @selected(!old('active', $customer->active))>Khóa</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
        <a class="btn btn-default" href="{{ route('admin.customers.index') }}">Quay lại</a>
    </form>
@endsection
