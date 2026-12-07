@extends('admin_layout')

@section('admin_content')
    <h1>Thêm tin tức</h1>
    @if (session('status'))
        <p class="alert alert-success" role="status">{{ session('status') }} <a href="{{ route('news') }}">Xem tin tức</a></p>
    @endif

    <form method="post" action="{{ route('admin.posts.store') }}">
        @csrf
        <div class="form-group">
            <label for="title">Tiêu đề</label>
            <input id="title" class="form-control" name="title" value="{{ old('title') }}" maxlength="160" required>
            @error('title') <p class="text-danger" role="alert">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea id="description" class="form-control" name="description" rows="2" maxlength="500" required>{{ old('description') }}</textarea>
            @error('description') <p class="text-danger" role="alert">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="content">Nội dung</label>
            <textarea id="content" class="form-control" name="content" rows="6" maxlength="10000" required>{{ old('content') }}</textarea>
            @error('content') <p class="text-danger" role="alert">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Đăng tin</button>
    </form>
@endsection
