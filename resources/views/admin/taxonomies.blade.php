@extends('admin_layout')

@section('admin_content')
    <h1>{{ $heading }}</h1>
    @include('elements.feedback')
    <section class="panel panel-default">
        <div class="panel-heading">Thêm mới</div>
        <div class="panel-body">
            @include('admin.taxonomy-form', ['entry' => null])
        </div>
    </section>
    @forelse ($entries as $entry)
        <section class="panel panel-default">
            <div class="panel-heading">{{ $entry->name }} · {{ $entry->visible ? 'Hiển thị' : 'Đang ẩn' }}</div>
            <div class="panel-body">
                @include('admin.taxonomy-form')
                <form method="post" action="{{ route('admin.taxonomies.destroy', [$type, $entry]) }}" class="form-group" onsubmit="return confirm('Xóa mục này?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Xóa</button>
                </form>
            </div>
        </section>
    @empty
        <p>Chưa có dữ liệu.</p>
    @endforelse
    {{ $entries->links('pagination::bootstrap-4') }}
@endsection
