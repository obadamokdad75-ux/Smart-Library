@extends('admin.layout')
@section('title', __('المحافظ'))

@section('content')
<div class="container pb-5">
    <h1 class="h4 mb-3">{{ __('المحافظ') }}</h1>

    @include('admin.messages')

    <div class="book-card p-3 table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('المستعير') }}</th>
                    <th>{{ __('رقم الهاتف') }}</th>
                    <th>{{ __('الرصيد') }}</th>
                    <th>{{ __('شحن') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td><span class="fw-semibold">{{ $user->name }}</span> <a class="btn btn-sm btn-outline-secondary mx-2" href="{{ route('admin.wallets.history', $user) }}">{{ __('السجل') }}</a></td>
                    <td><span dir="ltr">{{ $user->phone }}</span></td>
                    <td><span class="badge {{ $user->wallet > 0 ? 'text-bg-success' : 'text-bg-secondary' }}">{{ number_format($user->wallet) }} {{ __('ل.س') }}</span></td>
                    <td>
                        <form method="POST" action="{{ route('admin.wallets.charge', $user) }}" class="d-flex gap-2" style="max-width: 280px">
                            @csrf
                            <input type="number" name="amount" min="1" class="form-control" placeholder="{{ __('المبلغ') }}" aria-label="{{ __('المبلغ') }}" required>
                            <button class="btn btn-library text-nowrap">+ {{ __('شحن') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-secondary">{{ __('لا توجد بيانات.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
