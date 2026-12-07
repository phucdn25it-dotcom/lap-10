@extends('admin_layout')

@section('admin_content')
    <h1>{{ $product->exists ? 'Sửa sản phẩm' : 'Thêm sản phẩm' }}</h1>
    @include('elements.feedback')
    @if ($categories->isEmpty() || $brands->isEmpty())
        <p>Hãy tạo <a href="{{ route('admin.taxonomies.index', 'categories') }}">danh mục</a> và <a href="{{ route('admin.taxonomies.index', 'brands') }}">thương hiệu</a> trước khi lưu sản phẩm.</p>
    @endif
    <form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product->id) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists) @method('PATCH') @endif
        <div class="row">
            <div class="form-group col-sm-6">
                <label for="product-name">Tên sản phẩm</label>
                <input class="form-control" id="product-name" name="name" value="{{ old('name', $product->name) }}" required maxlength="160">
            </div>
            <div class="form-group col-sm-6">
                <label for="product-slug">Slug</label>
                <input class="form-control" id="product-slug" name="slug" value="{{ old('slug', $product->slug) }}" maxlength="180">
            </div>
            @foreach (['category_id' => ['Danh mục', $categories], 'brand_id' => ['Thương hiệu', $brands]] as $field => [$label, $choices])
                <div class="form-group col-sm-6">
                    <label for="{{ $field }}">{{ $label }}</label>
                    <select class="form-control" id="{{ $field }}" name="{{ $field }}" required>
                        <option value="">Chọn {{ mb_strtolower($label) }}</option>
                        @foreach ($choices as $choice)
                            <option value="{{ $choice->id }}" @selected(old($field, $product->{$field}) == $choice->id)>{{ $choice->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
            <div class="form-group col-sm-4">
                <label for="price">Giá (USD)</label>
                <input class="form-control" id="price" name="price" type="number" min="0" max="99999999.99" step=".01" value="{{ old('price', $product->price) }}" required>
            </div>
            <div class="form-group col-sm-4">
                <label for="stock">Số lượng kho</label>
                <input class="form-control" id="stock" name="stock" type="number" min="0" max="1000000" value="{{ old('stock', $product->stock ?? 0) }}" required>
            </div>
            <div class="form-group col-sm-4">
                <label for="product-visible">Trạng thái</label>
                <select class="form-control" id="product-visible" name="visible">
                    <option value="1" @selected(old('visible', $product->visible))>Hiển thị</option>
                    <option value="0" @selected(!old('visible', $product->visible))>Ẩn</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="photo">Ảnh JPG, PNG hoặc WebP tối đa 4 MB</label>
            @if ($product->exists)<p><img src="{{ asset($product->image) }}" alt="Ảnh hiện tại" width="80"></p>@endif
            <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" @required(!$product->exists)>
        </div>
        @foreach (['description' => 'Mô tả', 'content' => 'Nội dung chi tiết'] as $field => $label)
            <div class="form-group">
                <label for="{{ $field }}">{{ $label }}</label>
                <textarea class="form-control js-rich-text" id="{{ $field }}" name="{{ $field }}" rows="6">{{ old($field, $product->{$field}) }}</textarea>
            </div>
        @endforeach
        <button class="btn btn-primary" type="submit" @disabled($categories->isEmpty() || $brands->isEmpty())>Lưu sản phẩm</button>
        <a class="btn btn-default" href="{{ route('admin.products.index') }}">Quay lại</a>
    </form>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('backend/ckeditor/ckeditor5.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('backend/ckeditor/ckeditor5.umd.js') }}"></script>
    <script>
        if (window.CKEDITOR) {
            const { ClassicEditor, Essentials, Paragraph, Bold, Italic, Heading, BlockQuote, List } = window.CKEDITOR;
            document.querySelectorAll('.js-rich-text').forEach((field) => {
                ClassicEditor.create({
                    attachTo: field,
                    licenseKey: @json(config('app.ckeditor_license_key') ?: 'GPL'),
                    plugins: [Essentials, Paragraph, Bold, Italic, Heading, BlockQuote, List],
                    toolbar: ['heading', '|', 'bold', 'italic', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo']
                }).then(editor => {
                    field.form.addEventListener('submit', () => { field.value = editor.getData(); });
                }).catch(console.error);
            });
        }
    </script>
@endpush
