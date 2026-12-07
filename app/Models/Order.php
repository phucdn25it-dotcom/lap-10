<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = ['pending' => 'Chờ xử lý', 'processed' => 'Đã xử lý', 'cancelled' => 'Đã hủy'];

    public const PAYMENTS = ['cod' => 'Thanh toán khi nhận hàng', 'transfer' => 'Chuyển khoản (xác nhận thủ công)', 'card' => 'Thẻ (mô phỏng)'];

    protected $fillable = ['user_id', 'checkout_token', 'name', 'email', 'phone', 'address', 'notes', 'payment_method', 'status', 'subtotal', 'total'];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
