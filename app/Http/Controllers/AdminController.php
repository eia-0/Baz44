<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_orders' => Order::count(),
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'new_orders' => Order::where('status', 'Новая')->count()
        ];

        $recent_orders = Order::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recent_orders'));
    }

    public function orders()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Статус обновлен');
    }

    public function users()
    {
        $users = User::withCount('orders')->latest()->get();
        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $user->update(['role' => $request->role]);
        return back()->with('success', 'Роль обновлена');
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'Пользователь удален');
    }
}