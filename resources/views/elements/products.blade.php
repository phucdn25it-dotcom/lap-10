@forelse ($products as $product)
    <div class="col-sm-4">
        <div class="product-image-wrapper">
            <div class="productinfo text-center">
                <a href="{{ route('product.show', $product->slug) }}">
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                    <h2>${{ number_format((float) $product->price, 2) }}</h2>
                    <p>{{ $product->name }}</p>
                </a>
                @if ($product->stock > 0)
                    <form method="post" action="{{ route('cart.store') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button class="btn btn-default add-to-cart" type="submit">Thêm vào giỏ</button>
                    </form>
                @else
                    <p>Hết hàng</p>
                @endif
            </div>
        </div>
    </div>
@empty
    <p>Chưa có sản phẩm.</p>
@endforelse
