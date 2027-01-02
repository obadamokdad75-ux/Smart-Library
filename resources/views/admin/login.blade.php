@extends('admin.layout')
@section('title', __('دخول المدير'))

@section('content')
@php
    $book = 'M4 4h6a2 2 0 012 2 2 2 0 012-2h6v15h-6a2 2 0 00-2 2 2 2 0 00-2-2H4zM12 6v15';
    $features = [
        'الكتب' => $book,
        'الطلبيات' => 'M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6',
        'المحافظ' => 'M3 6h15v3h3v11H3zM16 14h.01',
    ];
@endphp
<div class="login-screen">
    <div class="login-cover">
        <div class="login-logo"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $book }}"/></svg></div>
        <h2>Smart Library</h2>
        <p>{{ __('إدارة الكتب والطلبيات من مكان واحد.') }}</p>
        <div class="login-features">
            @foreach ($features as $label => $icon)
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg>{{ __($label) }}</span>
            @endforeach
        </div>
    </div>
    <div class="login-side">
        <a class="lang-btn login-lang" href="{{ route('admin.lang', app()->getLocale() === 'ar' ? 'en' : 'ar') }}">{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</a>

        <div class="book-card login-card">
            <h1 class="h3 fw-bold mb-1">{{ __('لوحة المكتبة') }}</h1>
            <p class="text-secondary mb-4">{{ __('سجّل الدخول بحساب المدير.') }}</p>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">{{ __($errors->first()) }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <label for="phone" class="form-label">{{ __('رقم الهاتف') }}</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" dir="ltr" class="form-control form-control-lg mb-3" autocomplete="username" required autofocus>

                <label for="password" class="form-label">{{ __('كلمة المرور') }}</label>
                <div class="password-box mb-4" dir="ltr">
                    <input type="password" id="password" name="password" class="form-control form-control-lg" autocomplete="current-password" required>
                    <button type="button" aria-label="{{ __('عرض') }}" onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password'">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM12 15a3 3 0 100-6 3 3 0 000 6z"/></svg>
                    </button>
                </div>

                <button type="submit" class="btn btn-library btn-lg w-100">{{ __('دخول') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
