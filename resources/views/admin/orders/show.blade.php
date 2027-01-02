@extends('admin.layout')
@section('title', __('طلبية #') . $order->id)

@section('content')
@php
    $color = ['preparing' => 'text-bg-warning', 'shipped' => 'text-bg-info', 'delivered' => 'text-bg-success', 'returned' => 'text-bg-secondary'][$order->status] ?? 'text-bg-danger';
    $paid = $order->payment_status === 'paid';
@endphp
<div class="container pb-5">
    <h1 class="h4 mb-3">{{ __('طلبية #') }}{{ $order->id }}</h1>

    @include('admin.messages')

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="book-card p-3 table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>{{ __('الكتاب') }}</th><th>{{ __('الكمية') }}</th><th>{{ __('السعر') }}</th><th>{{ __('تاريخ الإرجاع') }}</th></tr></thead>
                    <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->book?->title }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->unit_price) }} {{ __('ل.س') }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($item->return_date)->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-between fw-bold p-2">
                    <span>{{ __('المبلغ') }}</span>
                    <span>{{ number_format($order->items->sum(fn ($item) => $item->quantity * $item->unit_price)) }} {{ __('ل.س') }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="book-card p-3 mb-3">
                <div class="fw-bold">{{ $order->user?->name }}</div>
                <div class="text-secondary mb-2"><span dir="ltr">{{ $order->user?->phone }}</span></div>
                <div>{{ __('العنوان:') }} {{ $order->location_info }}</div>
                <div>{{ __('طريقة الدفع') }}: {{ $order->payment_method === 'wallet' ? __('محفظة') : __('كاش') }}</div>
                <div>{{ __('معلومات الدفع:') }} {{ $order->payment_info ?: __('لا يوجد') }}</div>
            </div>

            <div class="book-card p-3">
                <div class="d-flex justify-content-between mb-3">
                    <span class="badge {{ $color }}">● {{ __($statuses[$order->status] ?? $order->status) }}</span>
                    <span class="badge {{ $paid ? 'text-bg-success' : 'text-bg-danger' }}">● {{ $paid ? __('مدفوع') : __('غير مدفوع') }}</span>
                </div>
                <div class="d-grid gap-2">
                    @foreach ($next as $status)
                        <form method="POST" action="{{ route('admin.orders.status', $order) }}" onsubmit="return confirm('{{ __('تأكيد تغيير الحالة؟') }}')">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ $status }}">
                            <button class="btn w-100 {{ $status === 'cancelled' ? 'btn-outline-danger' : 'btn-library' }}">{{ __($statuses[$status]) }}</button>
                        </form>
                    @endforeach

                    @if ($order->payment_method !== 'wallet')
                        <form method="POST" action="{{ route('admin.orders.payment', $order) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="payment_status" value="{{ $paid ? 'unpaid' : 'paid' }}">
                            <button class="btn btn-outline-secondary w-100">{{ $paid ? __('إلغاء الدفع') : __('تسجيل كمدفوع') }}</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
