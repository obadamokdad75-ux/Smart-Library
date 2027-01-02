<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'الكتب' => Book::count(),
                'التصنيفات' => Category::count(),
                'المستعيرون' => User::where('role', '!=', 'admin')->count(),
                'كتب قاربت على النفاد' => Book::where('quantity', '<=', 2)->count(),
                'الطلبيات' => Order::count(),
                'قيد التحضير' => Order::where('status', 'preparing')->count(),
                'غير مدفوع' => Order::where('payment_status', 'unpaid')->where('status', '!=', 'cancelled')->count(),
            ],
            'orders' => Order::with('user', 'items')->latest()->take(5)->get(),
            'lowStock' => Book::with('category')->where('quantity', '<=', 2)->orderBy('quantity')->take(5)->get(),
            'statuses' => OrderController::STATUSES,
        ]);
    }
}
