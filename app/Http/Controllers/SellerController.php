<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function dashboard()
    {
        return view('seller.dashboard');
    }

    public function orders()
    {
        $orders = Order::with('user')->latest()->get();
        return view('seller.orders', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Статус обновлен');
    }

    public function products()
    {
        $products = Product::latest()->get();
        return view('seller.products', compact('products'));
    }

    public function createProduct()
    {
        return view('seller.products-create');
    }

    public function storeProduct(Request $request)
    {
        Product::create($request->all());
        return redirect()->route('seller.products')->with('success', 'Товар создан');
    }

    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        return view('seller.products-edit', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->all());
        return redirect()->route('seller.products')->with('success', 'Товар обновлен');
    }
}