@extends('layout')

@section('title', 'Hồ sơ của tôi')

@section('content')
    <h1>Hồ sơ của tôi</h1>
    <form method="post" action="{{ route('customer.profile.update') }}">
        @csrf
        @foreach (['name' => ['Họ tên', 'text'], 'email' => ['Email', 'email'], 'phone' => ['Điện thoại', 'tel']] as $field => [$label, $type])
            <div class="form-group">
                <label for="{{ $field }}">{{ $label }}</label>
                <input class="form-control" id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $customer->{$field}) }}" required>
            </div>
        @endforeach
        <button class="btn btn-primary" type="submit">Lưu hồ sơ</button>
    </form>
@endsection
