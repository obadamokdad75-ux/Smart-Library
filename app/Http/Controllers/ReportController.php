<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Order_item;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function orders(Request $request)
    {
        $period = $request->validate([
            'from' => ['required', 'date'],
            'to'   => ['required', 'date', 'after_or_equal:from'],
        ]);

        $orders = Order::whereDate('created_at', '>=', $period['from'])
            ->whereDate('created_at', '<=', $period['to']);

        return response()->json([
            'total'     => (clone $orders)->count(),
            'by_status' => $orders->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function books(Request $request)
    {
        $period = $request->validate([
            'from' => ['required', 'date'],
            'to'   => ['required', 'date', 'after_or_equal:from'],
        ]);

        $books = Order_item::with('book:id,title')
            ->whereHas('order', fn ($q) => $q
                ->where('status', '!=', 'cancelled')
                ->whereDate('created_at', '>=', $period['from'])
                ->whereDate('created_at', '<=', $period['to']))
            ->selectRaw('book_id, sum(quantity) as total')
            ->groupBy('book_id')
            ->orderByDesc('total')
            ->get();

        return response()->json(['total_borrowed' => (int) $books->sum('total'), 'books' => $books]);
    }
}
