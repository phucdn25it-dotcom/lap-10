<aside class="left-sidebar">
    <form action="{{ route('product') }}" method="get" class="form-group">
        <label for="search-products">Tìm sản phẩm</label>
        <div class="input-group">
            <input id="search-products" name="q" class="form-control" value="{{ is_string(request('q')) ? request('q') : '' }}" maxlength="120">
            <span class="input-group-btn"><button class="btn btn-default" type="submit">Tìm</button></span>
        </div>
    </form>

    <h2>Danh mục</h2>
    <ul class="nav nav-pills nav-stacked">
        @forelse ($shopCategories as $category)
            <li><a href="{{ route('category.show', $category->slug) }}">{{ $category->name }}</a></li>
        @empty
            <li>Chưa có danh mục.</li>
        @endforelse
    </ul>

    <h2>Thương hiệu</h2>
    <ul class="nav nav-pills nav-stacked">
        @forelse ($shopBrands as $brand)
            <li><a href="{{ route('brand.show', $brand->slug) }}">{{ $brand->name }}</a></li>
        @empty
            <li>Chưa có thương hiệu.</li>
        @endforelse
    </ul>
</aside>
