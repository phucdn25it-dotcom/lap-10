@extends('admin_layout')

@section('admin_content')
    <h1>Khách hàng</h1>
    @include('elements.feedback')
    <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Họ tên</th><th>Email</th><th>Điện thoại</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            @forelse ($customers as $customer)
                <tr><td>{{ $customer->name }}</td><td>{{ $customer->email }}</td><td>{{ $customer->phone }}</td><td>{{ $customer->active ? 'Hoạt động' : 'Đã khóa' }}</td><td><a href="{{ route('admin.customers.edit', $customer) }}">Sửa</a></td></tr>
            @empty
                <tr><td colspan="5">Chưa có khách hàng.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $customers->links('pagination::bootstrap-4') }}
@endsection
