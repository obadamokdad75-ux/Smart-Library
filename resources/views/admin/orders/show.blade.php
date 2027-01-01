@extends('admin.layout')
@section('title', __('طلبية #') . $order->id)
@section('content')
<main class="container pb-5" style="max-width: 760px">
    @include('admin.messages')
    <div class="book-card p-4">
        <h1 class="h4">{{ __('طلبية #') }}{{ $order->id }}</h1>
        <p>{{ $order->user?->name }} — <span dir="ltr">{{ $order->user?->phone }}</span><br>
           {{ __('العنوان:') }} {{ $order->location_info }}<br>
           {{ __('معلومات الدفع:') }} {{ $order->payment_info ?: __('لا يوجد') }}</p>

        <table class="table">
            <thead><tr><th>{{ __('الكتاب') }}</th><th>{{ __('الكمية') }}</th><th>{{ __('السعر') }}</th><th>{{ __('تاريخ الإرجاع') }}</th></tr></thead>
            <tbody>
            @foreach ($order->items as $item)
                <tr><td>{{ $item->book?->title }}</td><td>{{ $item->quantity }}</td><td>{{ $item->unit_price }}</td><td>{{ $item->return_date }}</td></tr>
            @endforeach
            </tbody>
        </table>

        <p>{{ __('الحالة') }}: <strong>{{ __($statuses[$order->status] ?? $order->status) }}</strong></p>
        <div class="d-flex gap-2 flex-wrap mb-3">
            @foreach ($next as $status)
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" onsubmit="return confirm('{{ __('تأكيد تغيير الحالة؟') }}')">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="{{ $status }}">
                    <button class="btn btn-library">{{ __($statuses[$status]) }}</button>
                </form>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.orders.payment', $order) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="payment_status" value="{{ $order->payment_status === 'paid' ? 'unpaid' : 'paid' }}">
            <button class="btn btn-outline-secondary">{{ $order->payment_status === 'paid' ? __('إلغاء الدفع') : __('تسجيل كمدفوع') }}</button>
        </form>
    </div>
</main>
@endsection
