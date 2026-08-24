<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Items;
use Illuminate\Http\Request;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    // =====================================================
    // عرض كل المنتجات + البحث + الفلترة + Pagination
    // =====================================================
    public function index(Request $request)
    {
        $query = Items::query();

        // فلترة حسب التصنيف
        if ($request->filled('category')) {
            $query->where('itemgroupno', $request->category);
        }

        // فلترة حسب اللون
        if ($request->filled('color')) {
            $query->where('color', $request->color);
        }

        // البحث باسم المنتج
        if ($request->filled('search')) {
            $query->where(
                'itemname',
                'like',
                '%' . $request->search . '%'
            );
        }

        // تقسيم النتائج إلى صفحات
        $products = $query
            ->latest()
            ->paginate(10);

        return ProductResource::collection($products);
    }


    // =====================================================
    // عرض منتج واحد
    // =====================================================
    public function show($id)
    {
        $product = Items::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        return new ProductResource($product);
    }


    // =====================================================
    // إضافة منتج
    // =====================================================
    public function store(Request $request)
    {
        $request->validate([
            'itemname' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'color' => 'nullable|string|max:100',
            'itemgroupno' => 'required|exists:itemgroups,id',
        ]);

        $product = Items::create([
            'itemname' => $request->itemname,
            'price' => $request->price,
            'qty' => $request->qty,
            'color' => $request->color,
            'itemgroupno' => $request->itemgroupno,
            'image' => 'flower.jpg',
        ]);

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }


    // =====================================================
    // تعديل منتج
    // =====================================================
    public function update(Request $request, $id)
    {
        $product = Items::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $request->validate([
            'itemname' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'color' => 'nullable|string|max:100',
            'itemgroupno' => 'required|exists:itemgroups,id',
        ]);

        $product->update([
            'itemname' => $request->itemname,
            'price' => $request->price,
            'qty' => $request->qty,
            'color' => $request->color,
            'itemgroupno' => $request->itemgroupno,
        ]);

        return new ProductResource($product);
    }


    // =====================================================
    // حذف منتج
    // =====================================================
    public function destroy($id)
    {
        $product = Items::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $product->delete();

        return response()->json(null, 204);
    }
}