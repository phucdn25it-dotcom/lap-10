@extends('layout')

@section('title', 'Thông tin giao hàng')

@section('content')
    <h1>Thông tin giao hàng</h1>
    <form method="post" action="{{ route('checkout.shipping.store') }}">
        @csrf
        @foreach (['name' => ['Tên người nhận', 'text'], 'email' => ['Email nhận xác nhận', 'email'], 'phone' => ['Điện thoại', 'tel'], 'address' => ['Địa chỉ giao hàng', 'text']] as $field => [$label, $type])
            <div class="form-group">
                <label for="shipping-{{ $field }}">{{ $label }}</label>
                <input class="form-control" id="shipping-{{ $field }}" type="{{ $type }}" name="{{ $field }}" value="{{ old($field, $shipping[$field] ?? '') }}" required>
            </div>
        @endforeach
        <div class="form-group"><label for="shipping-notes">Ghi chú</label>
            <textarea class="form-control" id="shipping-notes" name="notes" rows="3">{{ old('notes', $shipping['notes'] ?? '') }}</textarea>
        </div>
        <button class="btn btn-primary" type="submit">Chọn thanh toán</button>
    </form>
@endsection
