@extends('layout')

@section('title', 'Giỏ hàng')

@section('content')
    <h1>Giỏ hàng</h1>
    @if ($items->isEmpty() && !$unavailable)
        <p>Giỏ hàng đang trống.</p>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th><th></th></tr></thead>
                <tbody>
                @foreach ($items as $item)
                    @php($product = $item['product'])
                    <tr>
                        <td><a href="{{ route('product.show', $product->slug) }}"><img src="{{ asset($product->image) }}" width="55" alt=""> {{ $product->name }}</a></td>
                        <td>${{ number_format((float) $product->price, 2) }}</td>
                        <td>
                            <form class="form-inline" method="post" action="{{ route('cart.update', $product->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="number" class="form-control input-sm" name="quantity" min="1" max="{{ max(1, min(999, $product->stock)) }}" aria-label="Số lượng {{ $product->name }}" value="{{ $item['quantity'] }}" required>
                                <button class="btn btn-default btn-sm" type="submit" @disabled(!$product->stock)>Cập nhật</button>
                            </form>
                            @if ($item['quantity'] > $product->stock)<small class="text-danger">Tồn kho hiện tại {{ $product->stock }}</small>@endif
                        </td>
                        <td>${{ number_format($item['cents'] / 100, 2) }}</td>
                        <td>@include('pages.remove-cart-item', ['id' => $product->id])</td>
                    </tr>
                @endforeach
                @foreach ($unavailable as $id)
                    <tr><td colspan="4">Sản phẩm #{{ $id }} hiện không khả dụng.</td><td>@include('pages.remove-cart-item')</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <p><strong>Tạm tính ${{ number_format($items->sum('cents') / 100, 2) }}</strong></p>
        @if ($items->isNotEmpty() && !$unavailable && !$items->contains(fn ($item) => $item['quantity'] > $item['product']->stock))
            <a class="btn btn-primary" href="{{ route('checkout.shipping') }}">Thanh toán</a>
        @endif
    @endif
    <a class="btn btn-default" href="{{ route('product') }}">Tiếp tục mua sắm</a>
@endsection
