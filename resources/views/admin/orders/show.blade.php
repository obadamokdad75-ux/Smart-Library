@extends('admin.layout')
@section('title', __('طلبية #') . $order->id)

@section('content')
@php
    $ar = app()->getLocale() === 'ar';
    $color = ['preparing' => 'text-bg-warning', 'shipped' => 'text-bg-info', 'delivered' => 'text-bg-success', 'returned' => 'text-bg-secondary'][$order->status] ?? 'text-bg-danger';
    $paid = $order->payment_status === 'paid';
    // الطلبية الملغاة ما بتتسجّل كمدفوعة
    $canPay = $order->payment_method !== 'wallet' && ($order->status !== 'cancelled' || $paid);
    $total = $order->items->sum(fn ($item) => $item->quantity * $item->unit_price);
@endphp
<div class="container pb-5">
    <div class="page-head">
        <div>
            <h1>{{ __('طلبية #') }}{{ $order->id }}</h1>
            <p><span dir="ltr">{{ $order->created_at->format('Y-m-d H:i') }}</span></p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('admin.orders.index') }}">{{ $ar ? 'العودة للطلبيات' : 'Back to orders' }}</a>
    </div>

    @include('admin.messages')

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="book-card dash-card">
                <div class="dash-head">
                    <h2>{{ $ar ? 'كتب الطلبية' : 'Order books' }}</h2>
                    <span class="count-pill">{{ $order->items->sum('quantity') }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>{{ __('الكتاب') }}</th><th>{{ __('الكمية') }}</th><th>{{ __('السعر') }}</th><th>{{ __('تاريخ الإرجاع') }}</th></tr></thead>
                        <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($item->book?->cover_image)
                                            <img class="stock-cover" src="{{ asset('storage/' . $item->book->cover_image) }}" alt="">
                                        @else
                                            <span class="stock-cover cover-empty"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h6a2 2 0 012 2 2 2 0 012-2h6v15h-6a2 2 0 00-2 2 2 2 0 00-2-2H4zM12 6v15"/></svg></span>
                                        @endif
                                        <span class="book-title">{{ $item->book?->title }}</span>
                                    </div>
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-nowrap">{{ number_format($item->unit_price) }} {{ __('ل.س') }}</td>
                                <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($item->return_date)->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-total">
                    <span>{{ __('المبلغ') }}</span>
                    <strong>{{ number_format($total) }} {{ __('ل.س') }}</strong>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="book-card dash-card mb-3">
                <div class="dash-head">
                    <h2>{{ __('الحالة') }}</h2>
                    <div class="d-flex gap-2">
                        <span class="badge {{ $color }}">● {{ __($statuses[$order->status] ?? $order->status) }}</span>
                        <span class="badge {{ $paid ? 'text-bg-success' : 'text-bg-danger' }}">● {{ $paid ? __('مدفوع') : __('غير مدفوع') }}</span>
                    </div>
                </div>
                @if ($next || $canPay)
                    <div class="d-grid gap-2 card-pad">
                        @foreach ($next as $status)
                            <form class="d-grid" method="POST" action="{{ route('admin.orders.status', $order) }}" onsubmit="return confirm('{{ __('تأكيد تغيير الحالة؟') }}')">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $status }}">
                                <button class="btn {{ $status === 'cancelled' ? 'btn-outline-danger' : 'btn-library' }}">{{ __($statuses[$status]) }}</button>
                            </form>
                        @endforeach

                        @if ($canPay)
                            <form class="d-grid" method="POST" action="{{ route('admin.orders.payment', $order) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="payment_status" value="{{ $paid ? 'unpaid' : 'paid' }}">
                                <button class="btn btn-outline-secondary">{{ $paid ? __('إلغاء الدفع') : __('تسجيل كمدفوع') }}</button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>

            <div class="book-card dash-card">
                <div class="dash-head"><h2>{{ __('المستعير') }}</h2></div>
                <div class="card-pad">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="avatar">{{ mb_substr($order->user?->name ?? '?', 0, 1) }}</span>
                        <div>
                            <div class="fw-semibold">{{ $order->user?->name }}</div>
                            <div class="small text-secondary"><span dir="ltr">{{ $order->user?->phone }}</span></div>
                        </div>
                    </div>
                    <dl class="info-list">
                        <div><dt>{{ rtrim(__('العنوان:'), ':') }}</dt><dd>{{ $order->location_info }}</dd></div>
                        <div><dt>{{ __('طريقة الدفع') }}</dt><dd>{{ $order->payment_method === 'wallet' ? __('محفظة') : __('كاش') }}</dd></div>
                        <div><dt>{{ rtrim(__('معلومات الدفع:'), ':') }}</dt><dd>{{ $order->payment_info ?: __('لا يوجد') }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
