<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class Cart
{
    public function __construct(private Session $session) {}

    public function quantities(): array
    {
        return $this->session->get('cart', []);
    }

    public function items(): Collection
    {
        $quantities = $this->quantities();

        return Product::published()->whereKey(array_keys($quantities))->get()->map(fn (Product $product) => [
            'product' => $product,
            'quantity' => $quantities[$product->id],
            'cents' => (int) round((float) $product->price * 100) * $quantities[$product->id],
        ]);
    }

    public function change(int $id, int $quantity): void
    {
        $cart = $this->quantities();

        if ($quantity === 0) {
            unset($cart[$id]);
        } else {
            $product = Product::published()->find($id);
            if (! $product || $quantity > $product->stock || $quantity > 999) {
                throw ValidationException::withMessages(['quantity' => 'Sản phẩm không khả dụng hoặc số lượng vượt tồn kho.']);
            }
            $cart[$id] = $quantity;
        }

        $this->session->put('cart', $cart);
    }

    public function clear(): void
    {
        $this->session->forget(['cart', 'shipping', 'checkout_token']);
    }
}
