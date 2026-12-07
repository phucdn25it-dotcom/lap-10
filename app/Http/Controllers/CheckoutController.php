<?php

namespace App\Http\Controllers;

use App\Mail\ShopMessage;
use App\Models\Order;
use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class CheckoutController extends Controller
{
    public function shipping(Request $request, Cart $cart)
    {
        if ($cart->quantities() === []) {
            return to_route('cart.index');
        }

        $shipping = $request->session()->get('shipping', $request->user('web')->only('name', 'email', 'phone'));

        return view('pages.shipping', compact('shipping'));
    }

    public function saveShipping(Request $request)
    {
        $shipping = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $request->session()->put(['shipping' => $shipping, 'checkout_token' => (string) Str::uuid()]);

        return to_route('checkout.payment');
    }

    public function payment(Request $request, Cart $cart)
    {
        $shipping = $request->session()->get('shipping');
        $token = $request->session()->get('checkout_token');
        if (! $shipping || ! $token) {
            return to_route('checkout.shipping');
        }

        $items = $cart->items();
        if ($items->count() !== count($cart->quantities()) || $items->isEmpty()) {
            return to_route('cart.index')->withErrors(['quantity' => 'Hãy kiểm tra sản phẩm còn khả dụng trong giỏ.']);
        }

        return view('pages.payment', compact('shipping', 'items', 'token'));
    }

    public function place(Request $request, Cart $cart)
    {
        $data = $request->validate([
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENTS))],
            'checkout_token' => ['required', 'uuid'],
        ]);

        $userId = $request->user('web')->id;
        $previous = Order::where('user_id', $userId)->where('checkout_token', $data['checkout_token'])->first();
        if ($previous) {
            return to_route('customer.orders.show', $previous);
        }

        $shipping = $request->session()->get('shipping');
        $token = $request->session()->get('checkout_token');
        $quantities = $cart->quantities();
        if (! $shipping || $token !== $data['checkout_token'] || $quantities === []) {
            return to_route('checkout.shipping')->withErrors(['checkout' => 'Vui lòng kiểm tra lại thông tin thanh toán.']);
        }

        $order = DB::transaction(function () use ($shipping, $data, $cart, $quantities, $userId) {
            $items = $cart->items()->sortBy('product.id');
            if ($items->count() !== count($quantities)) {
                $this->unavailable();
            }

            foreach ($items as $item) {
                $updated = Product::published()->whereKey($item['product']->id)
                    ->where('price', $item['product']->price)->where('stock', '>=', $item['quantity'])
                    ->decrement('stock', $item['quantity']);
                if ($updated !== 1) {
                    $this->unavailable();
                }
            }

            $amount = $items->sum('cents') / 100;
            $order = Order::create($shipping + $data + [
                'user_id' => $userId,
                'subtotal' => $amount,
                'total' => $amount,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'name' => $item['product']->name,
                    'price' => $item['product']->price,
                    'quantity' => $item['quantity'],
                ]);
            }

            return $order;
        }, 3);

        $cart->clear();

        try {
            $summary = 'Cảm ơn '.$order->name.'. Đơn #'.$order->id.' đã được ghi nhận. Tổng tiền: $'.number_format((float) $order->total, 2).'.';
            Mail::to($order->email)->send(new ShopMessage('Xác nhận đơn #'.$order->id, $summary));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return to_route('customer.orders.show', $order)->with('status', 'Đã đặt hàng. Email xác nhận chưa gửi được.');
        }

        return to_route('customer.orders.show', $order)->with('status', 'Đã đặt hàng thành công.');
    }

    private function unavailable(): never
    {
        throw ValidationException::withMessages(['quantity' => 'Sản phẩm hoặc tồn kho đã thay đổi. Vui lòng kiểm tra lại giỏ hàng.'])
            ->redirectTo(route('cart.index'));
    }
}
