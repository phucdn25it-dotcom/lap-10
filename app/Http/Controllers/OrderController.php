<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function customerIndex(Request $request)
    {
        $orders = Order::where('user_id', $request->user('web')->id)->latest('id')->paginate(15);

        return view('pages.orders', compact('orders'));
    }

    public function customerShow(Request $request, Order $order)
    {
        abort_unless((int) $order->user_id === (int) $request->user('web')->id, 404);

        return view('pages.order', ['order' => $order->load('items')]);
    }

    public function index(Request $request)
    {
        $data = $request->validate([
            'period' => ['nullable', Rule::in(['day', 'week', 'month', 'year'])],
            'date' => ['nullable', 'date_format:Y-m-d', 'required_with:period'],
            'status' => ['nullable', Rule::in(array_keys(Order::STATUSES))],
        ]);
        $query = Order::query();
        if (isset($data['period'], $data['date'])) {
            $date = Carbon::createFromFormat('!Y-m-d', $data['date']);
            [$start, $end] = match ($data['period']) {
                'day' => [$date, $date->copy()->addDay()],
                'week' => [$date->copy()->startOfWeek(), $date->copy()->startOfWeek()->addWeek()],
                'month' => [$date->copy()->startOfMonth(), $date->copy()->startOfMonth()->addMonth()],
                'year' => [$date->copy()->startOfYear(), $date->copy()->startOfYear()->addYear()],
            };
            $query->where('created_at', '>=', $start)->where('created_at', '<', $end);
        }

        if (isset($data['status'])) {
            $query->where('status', $data['status']);
        }

        $revenue = (clone $query)->where('status', 'processed')->sum('total');
        $orders = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.orders', compact('orders', 'revenue'));
    }

    public function show(Order $order)
    {
        return view('admin.order', ['order' => $order->load('items')]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Order::STATUSES))]]);
        DB::transaction(function () use ($order, $data) {
            $locked = Order::lockForUpdate()->findOrFail($order->id);
            if ($locked->status === 'cancelled' && $data['status'] !== 'cancelled') {
                abort(409, 'Đơn đã hủy không thể mở lại.');
            }
            if ($data['status'] === 'cancelled' && $locked->status !== 'cancelled') {
                $this->restoreStock($locked);
            }
            $locked->update($data);
        }, 3);

        return back()->with('status', 'Đã cập nhật đơn hàng.');
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            $locked = Order::lockForUpdate()->findOrFail($order->id);
            if ($locked->status === 'pending') {
                $this->restoreStock($locked);
            }
            $locked->delete();
        }, 3);

        return to_route('admin.orders.index')->with('status', 'Đã xóa đơn hàng.');
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items()->whereNotNull('product_id')->orderBy('product_id')->get() as $item) {
            Product::whereKey($item->product_id)->increment('stock', $item->quantity);
        }
    }
}
