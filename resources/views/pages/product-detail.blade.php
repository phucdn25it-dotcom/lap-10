@extends('layout')

@section('title', $product->name)

@section('content')
    <div class="row">
        <div class="col-sm-5"><img class="img-responsive" src="{{ asset($product->image) }}" alt="{{ $product->name }}"></div>
        <div class="col-sm-7">
            <h1>{{ $product->name }}</h1>
            <p>Mã sản phẩm #{{ $product->id }}</p>
            <p><strong>${{ number_format((float) $product->price, 2) }}</strong></p>
            @if ($product->category)
                <p>Danh mục <a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a></p>
            @endif
            @if ($product->brand)
                <p>Thương hiệu <a href="{{ route('brand.show', $product->brand->slug) }}">{{ $product->brand->name }}</a></p>
            @endif
            @if ($product->stock > 0)
                <p>Còn {{ $product->stock }} sản phẩm</p>
                <form method="post" action="{{ route('cart.store') }}" class="form-inline">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <label for="quantity">Số lượng</label>
                    <input id="quantity" name="quantity" class="form-control" type="number" min="1" max="{{ min(999, $product->stock) }}" value="1" required>
                    <button class="btn btn-primary" type="submit">Thêm vào giỏ</button>
                </form>
            @else
                <p>Hết hàng</p>
            @endif
        </div>
    </div>
    @if ($product->description)
        <h2>Mô tả</h2>
        {!! $product->description !!}
    @endif
    @if ($product->content)
        <h2>Chi tiết</h2>
        {!! $product->content !!}
    @endif
    @if ($related->isNotEmpty())
        <h2 class="title text-center">Sản phẩm liên quan</h2>
        <div class="row">@include('elements.products', ['products' => $related])</div>
    @endif
@endsection
