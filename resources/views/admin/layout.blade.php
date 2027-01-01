<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | المكتبة</title>
    <link href="{{ asset('css/bootstrap.rtl.min.css') }}" rel="stylesheet">
    <style>
        body { background: #f8fafc; }
        .btn-library { background: #0284c7; border-color: #0284c7; color: #fff; }
        .btn-library:hover, .btn-library:active { background: #0369a1 !important; border-color: #0369a1 !important; color: #fff !important; }
        .book-card { background: #fff; border: 1px solid #dee2e6; border-radius: 8px; }
        /* بدون هالة زرقاء على الحقول والأزرار */
        .form-control:focus, .form-select:focus, .form-check-input:focus { border-color: #dee2e6; box-shadow: none; }
        .btn:focus, .btn:active { box-shadow: none !important; }
    </style>
</head>
<body>
    @auth
        <nav class="container d-flex gap-3 py-3">
            <a class="btn btn-library" href="{{ route('admin.dashboard') }}">الرئيسية</a>
            <a class="btn btn-library" href="{{ route('admin.categories.index') }}">التصنيفات</a>
            <a class="btn btn-library" href="{{ route('admin.books.index') }}">الكتب</a>
            <a class="btn btn-library" href="{{ route('admin.orders.index') }}">الطلبيات</a>
            <a class="btn btn-library" href="{{ route('admin.reports') }}">التقارير</a>
        </nav>
    @endauth
    @yield('content')
</body>
</html>
