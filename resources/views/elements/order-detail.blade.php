<dl class="dl-horizontal">
    <dt>Trạng thái</dt><dd>{{ \App\Models\Order::STATUSES[$order->status] }}</dd>
    <dt>Ngày đặt</dt><dd>{{ $order->created_at->format('d/m/Y H:i') }}</dd>
    <dt>Người nhận</dt><dd>{{ $order->name }}</dd>
    <dt>Email</dt><dd>{{ $order->email }}</dd>
    <dt>Điện thoại</dt><dd>{{ $order->phone }}</dd>
    <dt>Địa chỉ</dt><dd>{{ $order->address }}</dd>
    <dt>Thanh toán</dt><dd>{{ \App\Models\Order::PAYMENTS[$order->payment_method] }}</dd>
    @if ($order->notes)<dt>Ghi chú</dt><dd>{{ $order->notes }}</dd>@endif
</dl>
<table class="table table-striped">
    <thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th></tr></thead>
    <tbody>
    @foreach ($order->items as $item)
        <tr><td>{{ $item->name }}</td><td>${{ number_format((float) $item->price, 2) }}</td><td>{{ $item->quantity }}</td><td>${{ number_format((float) $item->price * $item->quantity, 2) }}</td></tr>
    @endforeach
    </tbody>
</table>
<p><strong>Tổng tiền ${{ number_format((float) $order->total, 2) }}</strong></p>
