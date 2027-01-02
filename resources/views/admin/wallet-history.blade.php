@extends('admin.layout')
@section('title', __('سجل المحفظة'))

@section('content')
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
        <h1 class="h4">{{ __('سجل المحفظة') }}: {{ $user->name }}</h1>
        <a class="btn btn-outline-secondary text-nowrap" href="{{ route('admin.wallets') }}">{{ __('العودة للمحافظ') }}</a>
    </div>

    <div class="book-card p-3 mb-3">
        <div class="text-secondary small">{{ __('الرصيد') }}</div>
        <div class="fs-2 fw-bold">{{ number_format($user->wallet) }} {{ __('ل.س') }}</div>
    </div>

    <div class="book-card p-3 table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('التاريخ') }}</th>
                    <th>{{ __('الحركة') }}</th>
                    <th>{{ __('المبلغ') }}</th>
                    <th>{{ __('الرصيد بعدها') }}</th>
                    <th>{{ __('الطلبية') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($transactions as $row)
                <tr>
                    <td><span dir="ltr">{{ $row->created_at->format('Y-m-d H:i') }}</span></td>
                    <td>{{ __(['opening' => 'رصيد افتتاحي', 'topup' => 'شحن', 'payment' => 'دفع', 'refund' => 'إرجاع مبلغ'][$row->type] ?? $row->type) }}</td>
                    <td><span dir="ltr" class="fw-semibold {{ $row->amount < 0 ? 'text-danger' : 'text-success' }}">{{ $row->amount > 0 ? '+' : '' }}{{ number_format($row->amount) }}</span></td>
                    <td>{{ number_format($row->balance_after) }} {{ __('ل.س') }}</td>
                    <td>
                        @if ($row->order_id)
                            <a href="{{ route('admin.orders.show', $row->order_id) }}">#{{ $row->order_id }}</a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-secondary">{{ __('لا توجد حركات.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $transactions->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
