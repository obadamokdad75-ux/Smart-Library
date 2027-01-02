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
        $status = $request->validate(['status' => ['required', 'in:shipped,delivered,returned']])['status'];

        DB::transaction(function () use ($order, $status) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            $next = ['preparing' => 'shipped', 'shipped' => 'delivered', 'delivered' => 'returned'];
            abort_if(($next[$order->status] ?? null) !== $status, 422, 'Status change not allowed');

          

            if ($status === 'returned') {
                foreach ($order->items as $item) {
                    Book::whereKey($item->book_id)->increment('quantity', $item->quantity);
                }
            }

            $order->update(['status' => $status]);
            $order->notifications()->create([
           'user_id' => $order->user_id,
           'title'   => 'تحديث الطلبية #' . $order->id,
           'message' => [
               'shipped'   => 'تم إرسال طلبيتك',
               'delivered' => 'تم تسليم طلبيتك',
               'returned'  => 'تم استلام الكتب المرجعة',
           ][$status],
           'is_read' => false,
]);
        });

        return response()->json(['order' => $order->fresh('items.book')]);
    }

    public function updatePayment(Request $request, Order $order)
    {
        abort_if($order->payment_method === 'wallet', 422, 'Wallet orders are updated automatically');

        $data = $request->validate(['payment_status' => ['required', 'in:paid,unpaid']]);

        abort_if($order->status === 'cancelled' && $data['payment_status'] === 'paid', 422, 'A cancelled order cannot be marked as paid');

        $order->update($data);

        return response()->json(['order' => $order]);
    }
}
