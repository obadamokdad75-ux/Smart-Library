@extends('admin.layout')
@section('title', __('دخول المدير'))

@section('content')
<div class="login-screen">
    <div class="login-cover">
        <div class="login-logo">📚</div>
        <h2>Smart Library</h2>
        <p>{{ __('إدارة الكتب والطلبيات من مكان واحد.') }}</p>
    </div>
    <div class="login-side">
        <div class="book-card p-4 p-md-5 w-100" style="max-width: 400px">
            <div class="text-end">
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.lang', app()->getLocale() === 'ar' ? 'en' : 'ar') }}">{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</a>
            </div>
            <h1 class="h3 mb-1">{{ __('لوحة المكتبة') }}</h1>
            <p class="text-secondary mb-4">{{ __('سجّل الدخول بحساب المدير.') }}</p>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">{{ __($errors->first()) }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <label for="phone" class="form-label">{{ __('رقم الهاتف') }}</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" dir="ltr"
                       class="form-control form-control-lg mb-3" autocomplete="username" required autofocus>

                <label for="password" class="form-label">{{ __('كلمة المرور') }}</label>
                <input type="password" id="password" name="password" dir="ltr"
                       class="form-control form-control-lg mb-4" autocomplete="current-password" required>

                <button type="submit" class="btn btn-library btn-lg w-100">{{ __('دخول') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
