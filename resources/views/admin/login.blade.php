@extends('admin.layout')
@section('title', __('دخول المدير'))

@section('content')
<main class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="book-card p-4 p-md-5 w-100" style="max-width: 420px">
        <h1 class="h3 mb-1">{{ __('لوحة المكتبة') }}</h1>
        <p class="text-secondary mb-4">{{ __('سجّل الدخول بحساب المدير.') }}</p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ __($errors->first()) }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf
            <label for="phone" class="form-label">{{ __('رقم الهاتف') }}</label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" dir="ltr"
                   class="form-control mb-3" autocomplete="username" required autofocus>

            <label for="password" class="form-label">{{ __('كلمة المرور') }}</label>
            <input type="password" id="password" name="password" dir="ltr"
                   class="form-control mb-3" autocomplete="current-password" required>


            <button type="submit" class="btn btn-library w-100">{{ __('دخول') }}</button>
        </form>
    </div>
</main>
@endsection
