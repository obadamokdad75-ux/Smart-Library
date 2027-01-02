@extends('admin.layout')
@section('title', __('التقارير'))

@section('content')
<div class="container pb-5">
    <h1 class="h4 mb-3">{{ __('التقارير') }}</h1>

    @include('admin.messages')

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="book-card p-3">
                <div class="text-secondary small">{{ __('المدفوع:') }}</div>
                <div class="fs-2 fw-bold text-success">{{ number_format($paid) }} {{ __('ل.س') }}</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="book-card p-3">
                <div class="text-secondary small">{{ __('غير المدفوع:') }}</div>
                <div class="fs-2 fw-bold text-danger">{{ number_format($unpaid) }} {{ __('ل.س') }}</div>
            </div>
        </div>
    </div>

    <div class="book-card p-3 mb-3 table-responsive">
        <h2 class="h6">{{ __('أكثر الكتب استعارة') }}</h2>
        <table class="table align-middle mb-0">
            <thead><tr><th>{{ __('الكتاب') }}</th><th>{{ __('المؤلف') }}</th><th>{{ __('عدد النسخ') }}</th></tr></thead>
            <tbody>
            @forelse ($topBooks as $book)
                <tr><td class="fw-semibold">{{ $book->title }}</td><td>{{ $book->author }}</td><td>{{ $book->total }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-secondary">{{ __('لا توجد بيانات.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="book-card p-3 table-responsive">
        <h2 class="h6">{{ __('الطلبيات والإيرادات') }}</h2>
        <table class="table align-middle mb-0">
            <thead><tr><th>{{ __('الحالة') }}</th><th>{{ __('الدفع') }}</th><th>{{ __('عدد الطلبيات') }}</th><th>{{ __('المبلغ') }}</th></tr></thead>
            <tbody>
            @forelse ($summary as $row)
                <tr>
                    <td><span class="badge {{ ['preparing' => 'text-bg-warning', 'shipped' => 'text-bg-info', 'delivered' => 'text-bg-success', 'returned' => 'text-bg-secondary'][$row->status] ?? 'text-bg-danger' }}">● {{ __($statuses[$row->status] ?? $row->status) }}</span></td>
                    <td><span class="badge {{ $row->payment_status === 'paid' ? 'text-bg-success' : 'text-bg-danger' }}">● {{ $row->payment_status === 'paid' ? __('مدفوع') : __('غير مدفوع') }}</span></td>
                    <td>{{ $row->orders_count }}</td>
                    <td>{{ number_format($row->amount) }} {{ __('ل.س') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-secondary">{{ __('لا توجد طلبيات.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
