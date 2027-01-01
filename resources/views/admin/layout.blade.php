<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ __('المكتبة') }}</title>
    <link href="{{ asset(app()->getLocale() === 'ar' ? 'css/bootstrap.rtl.min.css' : 'css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { background: #f8fafc; }
        .btn-library { background: #0284c7; border-color: #0284c7; color: #fff; }
        .btn-library:hover, .btn-library:active { background: #0369a1 !important; border-color: #0369a1 !important; color: #fff !important; }
        .book-card { background: #fff; border: 1px solid #dee2e6; border-radius: 8px; }
        /* بدون هالة زرقاء على الحقول والأزرار */
        .form-control:focus, .form-select:focus, .form-check-input:focus { border-color: #dee2e6; box-shadow: none; }
        .btn:focus, .btn:active { box-shadow: none !important; }
    </style>
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
</head>
<body><div class="admin-shell"><aside class="admin-sidebar"><div class="admin-brand">Smart Library</div>
    <div class="container pt-3 text-end">
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.lang', app()->getLocale() === 'ar' ? 'en' : 'ar') }}">{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</a>
    </div>
    @auth
        <nav class="container d-flex gap-3 py-3">
            <a class="btn btn-library" href="{{ route('admin.dashboard') }}">{{ __('الرئيسية') }}</a>
            <a class="btn btn-library" href="{{ route('admin.categories.index') }}">{{ __('التصنيفات') }}</a>
            <a class="btn btn-library" href="{{ route('admin.books.index') }}">{{ __('الكتب') }}</a>
            <a class="btn btn-library" href="{{ route('admin.orders.index') }}">{{ __('الطلبيات') }}</a>
            <a class="btn btn-library" href="{{ route('admin.reports') }}">{{ __('التقارير') }}</a>
            <a class="btn btn-library" href="{{ route('admin.wallets') }}">{{ __('المحافظ') }}</a>
        
    @endauth
    </aside><main class="admin-main">@yield('content')
</main></div></body>
</html>
