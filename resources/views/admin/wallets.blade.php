@extends('admin.layout')
@section('title', __('المحافظ'))

@section('content')
<div class="container pb-5">
    @php $ar = app()->getLocale() === 'ar'; @endphp
    <div class="page-head">
        <div>
            <h1>{{ __('المحافظ') }}</h1>
            <p>{{ $ar ? 'عدد المستعيرين:' : 'Borrowers:' }} {{ $users->total() }}</p>
        </div>
    </div>

    @include('admin.messages')

    <div class="book-card dash-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>{{ __('المستعير') }}</th>
                        <th>{{ __('الرصيد') }}</th>
                        <th>{{ __('شحن') }}</th>
                        <th>{{ __('السجل') }}</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($users as $user)
                    <tr data-href="{{ route('admin.wallets.history', $user) }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar">{{ mb_substr($user->name, 0, 1) }}</span>
                                <div>
                                    <div class="fw-semibold">{{ $user->name }}</div>
                                    <div class="small text-secondary"><span dir="ltr">{{ $user->phone }}</span></div>
                                </div>
                            </div>
                        </td>
                        <td class="fw-bold text-nowrap">{{ number_format($user->wallet) }} {{ __('ل.س') }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.wallets.charge', $user) }}" class="charge-form"
                                  onsubmit="if (! confirm(@js(($ar ? 'تأكيد شحن محفظة ' : 'Confirm top-up for ') . $user->name . ': ') + this.amount.value)) return false; this.querySelector('button').disabled = true;">
                                @csrf
                                <input type="hidden" name="token" value="{{ \Illuminate\Support\Str::uuid() }}">
                                <input type="number" name="amount" min="1" class="form-control" placeholder="{{ __('المبلغ') }}" aria-label="{{ __('المبلغ') }}" required>
                                <button class="btn btn-library text-nowrap">{{ __('شحن') }}</button>
                            </form>
                        </td>
                        <td>
                            <a class="icon-btn" href="{{ route('admin.wallets.history', $user) }}" title="{{ __('السجل') }}" aria-label="{{ __('السجل') }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21a9 9 0 100-18 9 9 0 000 18zM12 7v5l3 2"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-secondary">{{ __('لا توجد بيانات.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $users->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
