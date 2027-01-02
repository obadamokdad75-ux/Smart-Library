@extends('admin.layout')
@section('title', __('سجل المحفظة'))

@section('content')
@php
    $types = [
        'opening' => ['رصيد افتتاحي', 'text-bg-secondary'],
        'topup'   => ['شحن', 'text-bg-success'],
        'payment' => ['دفع', 'text-bg-info'],
        'refund'  => ['إرجاع مبلغ', 'text-bg-warning'],
    ];
@endphp
<div class="container pb-5">
    <div class="page-head">
        <div>
            <h1>{{ __('سجل المحفظة') }}</h1>
            <p>{{ $user->name }} · <span dir="ltr">{{ $user->phone }}</span></p>
        </div>
        <a class="btn btn-outline-secondary text-nowrap" href="{{ route('admin.wallets') }}">{{ __('العودة للمحافظ') }}</a>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-lg-4">
            <div class="book-card p-3 stat">
                <div class="stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h15v3h3v11H3zM16 14h.01"/></svg></div>
                <div>
                    <div class="text-secondary small">{{ __('الرصيد') }}</div>
                    <div class="fs-2 fw-bold">{{ number_format($user->wallet) }} <small class="unit">{{ __('ل.س') }}</small></div>
                </div>
            </div>
        </div>
    </div>

    <div class="book-card dash-card">
        <div class="table-responsive">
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
                    @php [$label, $tone] = $types[$row->type] ?? [$row->type, 'text-bg-secondary']; @endphp
                    <tr>
                        <td class="text-nowrap"><span dir="ltr">{{ $row->created_at->format('Y-m-d H:i') }}</span></td>
                        <td><span class="badge {{ $tone }}">{{ __($label) }}</span></td>
                        <td><span dir="ltr" class="fw-semibold {{ $row->amount < 0 ? 'text-danger' : 'text-success' }}">{{ $row->amount > 0 ? '+' : '' }}{{ number_format($row->amount) }}</span></td>
                        <td class="text-nowrap">{{ number_format($row->balance_after) }} {{ __('ل.س') }}</td>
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
    </div>

    <div class="mt-4">{{ $transactions->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
