<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    public function index()
    {
        return response()->json(['orders' => Order::with('user', 'items.book')->latest()->get()]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $status = $request->validate(['status' => ['required', 'in:shipped,delivered']])['status'];

        DB::transaction(function () use ($order, $status) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            $next = ['preparing' => 'shipped', 'shipped' => 'delivered'];
            abort_if(($next[$order->status] ?? null) !== $status, 422, 'Status change not allowed');

            if ($status === 'shipped') {
                foreach ($order->items as $item) {
                    $done = Book::whereKey($item->book_id)
                        ->where('quantity', '>=', $item->quantity)
                        ->decrement('quantity', $item->quantity);
                    abort_if(! $done, 422, 'Not enough quantity: ' . $item->book->title);
                }
            }

            $order->update(['status' => $status]);
            $order->notifications()->create([
           'user_id' => $order->user_id,
           'title'   => 'تحديث الطلبية #' . $order->id,
           'message' => $status === 'shipped' ? 'تم إرسال طلبيتك' : 'تم تسليم طلبيتك',
           'is_read' => false,
]);
        });

        return response()->json(['order' => $order->fresh('items.book')]);
    }

    public function updatePayment(Request $request, Order $order)
    {
        $order->update($request->validate(['payment_status' => ['required', 'in:paid,unpaid']]));

        return response()->json(['order' => $order]);
    }
}
