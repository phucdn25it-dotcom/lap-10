@extends('admin_layout')

@section('admin_content')
    <h1>Đơn hàng và thống kê</h1>
    @include('elements.feedback')
    <form action="{{ route('admin.orders.index') }}" method="get" class="form-inline">
        <div class="form-group"><label for="period">Kỳ thống kê</label>
            <select class="form-control" name="period" id="period">
                @foreach (['' => 'Tất cả', 'day' => 'Ngày', 'week' => 'Tuần', 'month' => 'Tháng', 'year' => 'Năm'] as $period => $label)
                    <option value="{{ $period }}" @selected(request('period', '') === $period)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group"><label for="date">Ngày trong kỳ</label>
            <input class="form-control" name="date" id="date" type="date" value="{{ request('date', now()->toDateString()) }}">
        </div>
        <div class="form-group"><label for="status">Trạng thái</label>
            <select class="form-control" name="status" id="status">
                <option value="">Tất cả</option>
                @foreach (\App\Models\Order::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Lọc</button>
    </form>
    <p class="help-block">{{ $orders->total() }} đơn hàng · Tổng đơn đã xử lý ${{ number_format((float) $revenue, 2) }}</p>
    @include('elements.order-list', ['detailsRoute' => 'admin.orders.show'])
@endsection
