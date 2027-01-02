@extends('admin.layout')
@section('title', __('التقارير'))

@section('content')
<div class="container pb-5">
    @php $ar = app()->getLocale() === 'ar'; @endphp
    <div class="page-head">
        <div>
            <h1>{{ __('التقارير') }}</h1>
            <p>{{ $ar ? 'المبالغ بدون الطلبيات الملغاة.' : 'Totals exclude cancelled orders.' }}</p>
        </div>
    </div>

    @include('admin.messages')

    <div class="row g-3 mb-3">
        @foreach ([
            ['المدفوع:', $paid, 'stat-success', 'M5 12l5 5 9-10'],
            ['غير المدفوع:', $unpaid, 'stat-danger', 'M3 6h18v12H3zM3 10h18'],
        ] as [$label, $value, $tone, $icon])
            <div class="col-sm-6">
                <div class="book-card p-3 stat {{ $tone }}">
                    <div class="stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg></div>
                    <div>
                        <div class="text-secondary small">{{ rtrim(__($label), ':') }}</div>
                        <div class="fs-2 fw-bold">{{ number_format($value) }} <small class="unit">{{ __('ل.س') }}</small></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="book-card dash-card h-100">
                <div class="dash-head"><h2>{{ __('أكثر الكتب استعارة') }}</h2></div>
                @forelse ($topBooks as $book)
                    <div class="stock-row">
                        <span class="avatar">{{ $loop->iteration }}</span>
                        <span class="stock-info">{{ $book->title }}<small>{{ $book->author }}</small></span>
                        <span class="count-pill" title="{{ __('عدد النسخ') }}">{{ $book->total }}</span>
                    </div>
                @empty
                    <p class="text-secondary m-0 p-3">{{ __('لا توجد بيانات.') }}</p>
                @endforelse
            </div>
        </div>
        <div class="col-lg-6">
            <div class="book-card dash-card h-100">
                <div class="dash-head"><h2>{{ __('الطلبيات والإيرادات') }}</h2></div>
                <div class="table-responsive">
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
        </div>
    </div>
</div>
@endsection
