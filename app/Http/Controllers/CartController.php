<?php

namespace App\Http\Controllers;

use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Cart $cart)
    {
        $items = $cart->items();
        $unavailable = array_diff(array_keys($cart->quantities()), $items->pluck('product.id')->all());

        return view('pages.cart', compact('items', 'unavailable'));
    }

    public function store(Request $request, Cart $cart)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
            'quantity' => ['required', 'integer', 'between:1,999'],
        ]);
        $existing = $cart->quantities()[$data['product_id']] ?? 0;
        $cart->change($data['product_id'], $existing + $data['quantity']);

        return to_route('cart.index')->with('status', 'Đã thêm vào giỏ.');
    }

    public function update(Request $request, int $id, Cart $cart)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'between:1,999']]);
        $cart->change($id, $data['quantity']);

        return to_route('cart.index');
    }

    public function destroy(int $id, Cart $cart)
    {
        $cart->change($id, 0);

        return to_route('cart.index');
    }
}
