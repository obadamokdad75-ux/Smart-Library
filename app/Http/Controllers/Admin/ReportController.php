<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // عناصر كل الطلبيات
        $items = fn () => DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id');

        // التقرير 1: أكثر الكتب استعارة (بدون الملغاة)
        $topBooks = $items()
            ->join('books', 'books.id', '=', 'order_items.book_id')
            ->where('orders.status', '!=', 'cancelled')
            ->groupBy('books.id', 'books.title', 'books.author')
            ->select('books.title', 'books.author', DB::raw('SUM(order_items.quantity) as total'))
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // التقرير 2: الطلبيات والإيرادات حسب الحالة والدفع
        $summary = $items()
            ->groupBy('orders.status', 'orders.payment_status')
            ->select(
                'orders.status',
                'orders.payment_status',
                DB::raw('COUNT(DISTINCT orders.id) as orders_count'),
                DB::raw('SUM(order_items.quantity * order_items.unit_price) as amount')
            )
            ->get();

        $valid = $summary->where('status', '!=', 'cancelled');

        return view('admin.reports', [
            'topBooks' => $topBooks,
            'summary'  => $summary,
            'paid'     => $valid->where('payment_status', 'paid')->sum('amount'),
            'unpaid'   => $valid->where('payment_status', 'unpaid')->sum('amount'),
            'statuses' => OrderController::STATUSES,
        ]);
    }
}
