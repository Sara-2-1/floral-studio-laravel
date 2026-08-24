<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Itemgroup;
use App\Models\Items;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;


class ItemsController extends Controller
{
      public function ShowItemGroup()
    {
        $data = Itemgroup::all();
        $count = $data->count();

        return view('welcome', [
            'data' => $data,
            'count' => $count
        ]);
    }

    public function categories()
    {
        $data = Itemgroup::all();

        return view('categories', [
            'data' => $data
        ]);
    }

  // عرض المنتجات للعميل في واجهة المتجر فقط
public function showProducts() {
    $data = Items::all();
    return view('showproduct', ['data' => $data]);
}
    public function AddtoCart($id)
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $cartItem = Cart::where('user_id', auth()->id())
        ->where('product_id', $id)
        ->first();

    if ($cartItem) {
        $cartItem->increment('quantity');
    } else {
        Cart::create([
            'user_id' => auth()->id(),
            'product_id' => $id,
            'quantity' => 1,
        ]);
    }

    return redirect()->back()
        ->with('success', 'تمت إضافة المنتج إلى السلة');
}
public function Checkout()
{
    $cartitems = Cart::with('product')
        ->where('user_id', auth()->id())
        ->get();

    $total = $cartitems->sum(function ($row) {
        return $row->product->price * $row->quantity;
    });

    return view('checkout', [
        'cartitems' => $cartitems,
        'total' => $total,
    ]);
}   
public function SaveCheckout(){
    return view("success");
}

 public function getItemsByGroup($id)
{
    // جلب العناصر التي تنتمي لهذه المجموعة فقط
    $data = Items::where('itemgroupno', $id)->get();

    return view('showproduct', ['data' => $data]);
}
public function increaseCart($id)
{
    $cartItem = Cart::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    $cartItem->increment('quantity');

    return redirect()->back();
}


public function decreaseCart($id)
{
    $cartItem = Cart::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    if ($cartItem->quantity > 1) {
        $cartItem->decrement('quantity');
    } else {
        $cartItem->delete();
    }

    return redirect()->back();
}


public function removeFromCart($id)
{
    $cartItem = Cart::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    $cartItem->delete();

    return redirect()->back();
}
public function placeOrder(OrderService $orderService)
{
    $order = $orderService->createOrderFromCart(auth()->id());

    return redirect()
        ->route('order.success', $order->id);
}
public function orderSuccess($id)
{
    $order = Order::with('orderItems.product')
        ->where('user_id', auth()->id())
        ->findOrFail($id);

    return view('success', [
        'order' => $order
    ]);
}
}
   
                
          
                        
                            
          
                        
                        