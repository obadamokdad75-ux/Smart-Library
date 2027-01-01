@extends('admin.layout')
@section('title', __('التقارير'))
@section('content')
<main class="container pb-5">
    <h1 class="h4 mb-3">{{ __('التقارير') }}</h1>
    @include('admin.messages')

    <div class="book-card p-3 mb-4 table-responsive">
        <h2 class="h5">{{ __('أكثر الكتب استعارة') }}</h2>
        <table class="table mb-0">
            <thead><tr><th>{{ __('الكتاب') }}</th><th>{{ __('المؤلف') }}</th><th>{{ __('عدد النسخ') }}</th></tr></thead>
            <tbody>
            @forelse ($topBooks as $book)
                <tr><td>{{ $book->title }}</td><td>{{ $book->author }}</td><td>{{ $book->total }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-secondary">{{ __('لا توجد بيانات.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="book-card p-3 table-responsive">
        <h2 class="h5">{{ __('الطلبيات والإيرادات') }}</h2>
        <p>{{ __('المدفوع:') }} <strong>{{ number_format($paid) }}</strong> {{ __('ل.س') }} — {{ __('غير المدفوع:') }} <strong>{{ number_format($unpaid) }}</strong> {{ __('ل.س') }}</p>
        <table class="table mb-0">
            <thead><tr><th>{{ __('الحالة') }}</th><th>{{ __('الدفع') }}</th><th>{{ __('عدد الطلبيات') }}</th><th>{{ __('المبلغ') }}</th></tr></thead>
            <tbody>
            @forelse ($summary as $row)
                <tr>
                    <td>{{ __($statuses[$row->status] ?? $row->status) }}</td>
                    <td>{{ $row->payment_status === 'paid' ? __('مدفوع') : __('غير مدفوع') }}</td>
                    <td>{{ $row->orders_count }}</td>
                    <td>{{ number_format($row->amount) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-secondary">{{ __('لا توجد طلبيات.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection
