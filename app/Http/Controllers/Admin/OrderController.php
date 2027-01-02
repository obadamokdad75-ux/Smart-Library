<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public const STATUSES = [
        'preparing' => 'قيد التحضير',
        'shipped'   => 'تم الإرسال',
        'delivered' => 'مستلمة',
         'returned'  => 'مرجعة',
        'cancelled' => 'ملغاة',
    ];


    public const NEXT = [
        'preparing' => ['shipped', 'cancelled'],
        'delivered'=>['returned'],
        'shipped'   => ['delivered'],
    ];

    public function index(Request $request)
    {
        return view('admin.orders.index', [
           'orders'   => Order::with('user', 'items')
                ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
                ->when($request->query('payment'), fn ($q, $payment) => $q->where('payment_status', $payment))
                // متل عدّاد الرئيسية: الملغاة ما بتنعدّ غير مدفوعة
                ->when($request->query('payment') === 'unpaid', fn ($q) => $q->where('status', '!=', 'cancelled'))
                ->when($request->query('date'), fn ($q, $date) => $q->whereDate('created_at', $date))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'statuses' => self::STATUSES,
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', [
            'order'    => $order->load('user', 'items.book'),
            'statuses' => self::STATUSES,
            'next'     => self::NEXT[$order->status] ?? [],
        ]);
    }

    public function status(Request $request, Order $order)
    {
        $status = $request->validate(['status' => ['required', 'string']])['status'];

        DB::transaction(function () use ($order, $status) {
           $order = Order::lockForUpdate()->findOrFail($order->id);
            if (! in_array($status, self::NEXT[$order->status] ?? [], true)) {
                throw ValidationException::withMessages(['status' => 'لا يمكن الانتقال إلى هذه الحالة.']);
            }
if (in_array($status, ['returned', 'cancelled'], true)) {
    foreach ($order->items as $item) {
        Book::whereKey($item->book_id)->increment('quantity', $item->quantity);
    }
}

            $order->update(['status' => $status]);


            if ($status === 'cancelled' && $order->payment_method === 'wallet') {
                $total = $order->items->sum(fn ($item) => $item->quantity * $item->unit_price);
                $order->user()->increment('wallet', $total);
                \App\Models\WalletTransaction::record($order->user_id, 'refund', $total, $order->id, auth()->id());
                $order->update(['payment_status' => 'unpaid']);
            }

            $order->notifications()->create([
                'user_id' => $order->user_id,
                'title'   => 'تحديث الطلبية #' . $order->id,
                'message' => 'حالة طلبيتك الآن: ' . self::STATUSES[$status],
                'is_read' => false,
            ]);
        });

        return back()->with('success', 'تم تحديث حالة الطلبية.');
    }

    public function payment(Request $request, Order $order)
    {
        if ($order->payment_method === 'wallet') {
            return back()->withErrors(['payment' => 'طلبية المحفظة تتحدّث تلقائياً.']);
        }

        $data = $request->validate(['payment_status' => ['required', 'in:paid,unpaid']]);

        if ($order->status === 'cancelled' && $data['payment_status'] === 'paid') {
            return back()->withErrors(['payment' => 'لا يمكن تسجيل طلبية ملغاة كمدفوعة.']);
        }

        $order->update($data);

        return back()->with('success', 'تم تحديث حالة الدفع.');
    }
}
