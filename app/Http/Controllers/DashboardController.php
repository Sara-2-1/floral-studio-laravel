<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Itemgroup;
use App\Models\Items;
use App\Models\Order;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    // =====================================================
    // Dashboard
    // =====================================================

   public function DisplayItems()
{

    $groupsCount = Itemgroup::count();
    $itemsCount = Items::count();

    $ordersCount = Order::where('status', 'pending')
        ->count();

    return view('admin.dashboard', [
        'groupsCount' => $groupsCount,
        'itemsCount' => $itemsCount,
        'ordersCount' => $ordersCount,
    ]);
}


    // =====================================================
    // Products
    // =====================================================

  // READ
public function additem()
{
    $data = Items::latest()
        ->paginate(10);

    return view('admin.additems', [
        'data' => $data
    ]);
}


    

        // CREATE
public function saveItem(StoreProductRequest $request)
{
    $imageName = 'flower.jpg';

    if ($request->hasFile('image')) {
        $file = $request->file('image');

        $imageName =
            time() . '_' .
            uniqid() . '.' .
            $file->getClientOriginalExtension();

        $file->move(
            public_path('image'),
            $imageName
        );
    }

    Items::create([
        'itemname' => $request->itemname,
        'price' => $request->price,
        'qty' => $request->qty,
        'color' => $request->color,
        'itemgroupno' => $request->itemgroupno,
        'image' => $imageName,
    ]);

    return redirect()
        ->route('admin.additem')
        ->with('success', 'تمت إضافة المنتج بنجاح');
}

 // EDIT FORM
public function editItem($id)
{
    $item = Items::findOrFail($id);

    return view('admin.edit', [
        'item' => $item
    ]);
}


// UPDATE
public function updateItem(UpdateProductRequest $request, $id)
{
    $item = Items::findOrFail($id);

    $item->itemname = $request->itemname;
    $item->price = $request->price;
    $item->qty = $request->qty;
    $item->color = $request->color;
    $item->itemgroupno = $request->itemgroupno;

    if ($request->hasFile('image')) {
        $file = $request->file('image');

        $imageName =
            time() . '_' .
            uniqid() . '.' .
            $file->getClientOriginalExtension();

        $file->move(
            public_path('image'),
            $imageName
        );

        $item->image = $imageName;
    }

    $item->save();

    return redirect()
        ->route('admin.additem')
        ->with('success', 'تم تعديل المنتج بنجاح');
}
    // DELETE
public function deleteItem($id)
{
    $item = Items::findOrFail($id);

    $item->delete();

    return redirect()
        ->route('admin.additem')
        ->with('success', 'تم حذف المنتج بنجاح');
}

    // =====================================================
    // Groups
    // =====================================================

    // عرض المجموعات
    public function displayadditemsgroup()
    {

        $data = Itemgroup::all();

        return view('admin.addgroupsitem', [
            'data' => $data
        ]);
    }


    // إضافة مجموعة جديدة
    public function saveGroup(Request $request)
    {
        $request->validate([
            'itemgroupname' => 'required|string|max:255',
        ]);

        Itemgroup::create([
            'itemgroupname' => $request->itemgroupname
        ]);


        return redirect()
            ->route('addgritem')
            ->with('success', 'تمت إضافة المجموعة بنجاح');
    }


    // فتح صفحة تعديل المجموعة
    public function editGroup($id)
    {
        $item = Itemgroup::findOrFail($id);

        return view('admin.editgroup', [
            'item' => $item
        ]);
    }


    // تحديث المجموعة
    public function updateGroup(Request $request, $id)
    {
        $request->validate([
            'itemgroupname' => 'required|string|max:255',
        ]);


        $item = Itemgroup::findOrFail($id);

        $item->itemgroupname = $request->itemgroupname;

        $item->save();


        return redirect()
            ->route('addgritem')
            ->with('success', 'تم تعديل المجموعة بنجاح');
    }


    // حذف المجموعة
    public function deleteGroup($id)
    {
        $item = Itemgroup::findOrFail($id);

        $item->delete();


        return redirect()
            ->route('addgritem')
            ->with('success', 'تم حذف المجموعة بنجاح');
    }


    // =====================================================
    // Other
    // =====================================================

    public function bills()
    {
        return view('admin.bills');
    }


  public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
}
 

// =====================================================
// Orders
// =====================================================


// عرض تفاصيل طلب
public function orders()
{
   $orders = Order::with('user:id,name')
    ->latest()
    ->paginate(10);
    return view('admin.orders', [
        'orders' => $orders
    ]);
}
public function showOrder($id)
{
    $order = Order::with([
        'user',
        'orderItems.product'
    ])->findOrFail($id);

    return view('admin.order-details', [
        'order' => $order
    ]);
}


// تحديث حالة الطلب
public function updateOrderStatus(UpdateOrderStatusRequest $request, $id)
{
    $order = Order::findOrFail($id);

    $order->status = $request->status;
    $order->save();

    return redirect()
        ->route('admin.orders.show', $order->id)
        ->with('success', 'تم تحديث حالة الطلب بنجاح');
}
 
}