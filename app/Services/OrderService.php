<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createOrderFromCart(int $userId): Order
    {
        $cartItems = Cart::with('product')
            ->where('user_id', $userId)
            ->get();

        if ($cartItems->isEmpty()) {
            throw new \Exception('السلة فارغة.');
        }

        return DB::transaction(function () use ($cartItems, $userId) {
        // حساب الإجمالي

            $total = $cartItems->sum(function ($row) {
                return $row->product->price * $row->quantity;
            });
        // إنشاء الطلب
            $order = Order::create([
                'user_id' => $userId,
                'status' => 'pending',
                'total' => $total,
            ]);
        // نسخ منتجات السلة إلى order_items
            foreach ($cartItems as $row) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $row->product_id,
                    'quantity' => $row->quantity,
                    'price' => $row->product->price,
                ]);
            }
        // تفريغ السلة
            Cart::where('user_id', $userId)->delete();

            return $order;
        });
    }
}
