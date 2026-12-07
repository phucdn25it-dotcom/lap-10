<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>Mã đơn</th><th>Ngày đặt</th><th>Người nhận</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td><a href="{{ route($detailsRoute, $order) }}">#{{ $order->id }}</a></td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $order->name }}</td>
                <td>${{ number_format((float) $order->total, 2) }}</td>
                <td>{{ \App\Models\Order::STATUSES[$order->status] }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Chưa có đơn hàng phù hợp.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $orders->links('pagination::bootstrap-4') }}
