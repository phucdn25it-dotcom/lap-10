@extends('layout')

@section('title', 'Xác nhận đặt hàng')

@section('content')
    <h1>Xác nhận đặt hàng</h1>
    <p>{{ $shipping['name'] }} · {{ $shipping['phone'] }} · {{ $shipping['address'] }} <a href="{{ route('checkout.shipping') }}">Sửa</a></p>
    <table class="table table-striped">
        <thead><tr><th>Sản phẩm</th><th>Số lượng</th><th>Thành tiền</th></tr></thead>
        <tbody>
        @foreach ($items as $item)
            <tr><td>{{ $item['product']->name }}</td><td>{{ $item['quantity'] }}</td><td>${{ number_format($item['cents'] / 100, 2) }}</td></tr>
        @endforeach
        </tbody>
    </table>
    <p><strong>Tổng tiền ${{ number_format($items->sum('cents') / 100, 2) }}</strong></p>
    <form method="post" action="{{ route('checkout.place') }}">
        @csrf
        <input type="hidden" name="checkout_token" value="{{ $token }}">
        <fieldset>
            <legend>Phương thức thanh toán</legend>
            @foreach (\App\Models\Order::PAYMENTS as $value => $label)
                <div class="radio"><label><input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method', 'cod') === $value) required> {{ $label }}</label></div>
            @endforeach
        </fieldset>
        <button class="btn btn-primary" type="submit">Đặt hàng</button>
        <a class="btn btn-default" href="{{ route('cart.index') }}">Về giỏ hàng</a>
    </form>
@endsection
