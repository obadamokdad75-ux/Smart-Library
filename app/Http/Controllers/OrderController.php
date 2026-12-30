<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'orders' => $request->user()->orders()->with('items.book')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'location_info'       => ['required', 'string'],
            'payment_info'        => ['nullable', 'string'],
            'items'               => ['required', 'array', 'min:1'],
            'items.*.book_id'     => ['required', 'integer', 'distinct', 'exists:books,id'],
            'items.*.quantity'    => ['required', 'integer', 'min:1'],
            'items.*.return_date' => ['required', 'date', 'after:today', 'before_or_equal:+30 days'],
        ]);

        $order = DB::transaction(function () use ($request, $data) {
            $order = $request->user()->orders()->create([
                'location_info' => $data['location_info'],
                'payment_info'  => $data['payment_info'] ?? '',
            ]);

            foreach ($data['items'] as $item) {
                $book = Book::findOrFail($item['book_id']);
              //  abort_if($book->quantity < $item['quantity'], 422, __('Not enough quantity: :title', ['title' => $book->title]));
             $done = Book::whereKey($book->id)
              ->where('quantity', '>=', $item['quantity'])
             ->decrement('quantity', $item['quantity']);
            abort_if(! $done, 422, __('Not enough quantity: :title', ['title' => $book->title]));

         
                $order->items()->create($item + ['unit_price' => $book->price]);
            }

            return $order;
        });

        return response()->json(['order' => $order->fresh('items.book')], 201);
    }
}
