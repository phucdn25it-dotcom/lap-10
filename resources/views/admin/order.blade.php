@extends('admin_layout')

@section('admin_content')
    <h1>Đơn hàng #{{ $order->id }}</h1>
    @include('elements.feedback')
    @include('elements.order-detail')
    @unless ($order->status === 'cancelled')
        <form class="form-inline" method="post" action="{{ route('admin.orders.update', $order) }}">
            @csrf
            @method('PATCH')
            <label for="order-status">Cập nhật trạng thái</label>
            <select class="form-control" name="status" id="order-status">
                @foreach (\App\Models\Order::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary" type="submit">Lưu trạng thái</button>
        </form>
    @endunless
    <form method="post" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('Xóa đơn hàng này?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger" type="submit">Xóa đơn hàng</button>
        <a class="btn btn-default" href="{{ route('admin.orders.index') }}">Quay lại</a>
    </form>
@endsection
