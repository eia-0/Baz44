<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function checkout()
    {
        // Находим корзину пользователя
        $cart = Cart::where('user_id', Auth::id())->first();
        
        if (!$cart) {
            return redirect()->route('home')->with('error', 'Корзина пуста');
        }

        $cartItems = CartItem::with('product')->where('cart_id', $cart->id)->get();
        $total = $cartItems->sum(function($item) {
            return $item->quantity * $item->product->price;
        });

        return view('orders.checkout', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'payment' => 'required|string',
            'delivery_method' => 'required|string',
        ]);

        // Находим корзину пользователя
        $cart = Cart::where('user_id', Auth::id())->first();
        
        if (!$cart) {
            return back()->with('error', 'Корзина пуста');
        }

        $cartItems = CartItem::with('product')->where('cart_id', $cart->id)->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Корзина пуста');
        }

        // Создаем заказ
        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->customer_name,
            'address' => $request->address,
            'payment' => $request->payment,
            'delivery_method' => $request->delivery_method,
            'total_amount' => $cartItems->sum(function($item) {
                return $item->quantity * $item->product->price;
            }),
            'status' => 'Новая'
        ]);

        // Создаем элементы заказа
        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->product->price
            ]);
        }

        // Очищаем корзину
        CartItem::where('cart_id', $cart->id)->delete();

        return redirect()->route('orders.index')->with('success', 'Заказ успешно оформлен!');
    }

    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }
}