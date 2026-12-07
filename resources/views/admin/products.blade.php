@extends('admin_layout')

@section('admin_content')
    <h1>Sản phẩm và tồn kho</h1>
    @include('elements.feedback')
    <p><a class="btn btn-primary" href="{{ route('admin.products.create') }}">Thêm sản phẩm</a></p>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Ảnh</th><th>Tên sản phẩm</th><th>Danh mục</th><th>Thương hiệu</th><th>Giá</th><th>Tồn kho</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td><img src="{{ asset($product->image) }}" width="48" alt=""></td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category?->name }}</td>
                    <td>{{ $product->brand?->name }}</td>
                    <td>${{ number_format((float) $product->price, 2) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->visible ? 'Hiển thị' : 'Ẩn' }}</td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product->id) }}">Sửa</a>
                        <form method="post" action="{{ route('admin.products.destroy', $product->id) }}" onsubmit="return confirm('Xóa sản phẩm này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link text-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">Chưa có sản phẩm.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links('pagination::bootstrap-4') }}
@endsection
