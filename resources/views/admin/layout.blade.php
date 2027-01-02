@php
    $ar = app()->getLocale() === 'ar';
    $links = [
        ['admin.dashboard', 'admin.dashboard', 'الرئيسية', 'M3 11l9-8 9 8v10h-6v-6H9v6H3z'],
        ['admin.categories.index', 'admin.categories.*', 'التصنيفات', 'M3 3h8l10 10-8 8L3 11zM7.5 7.5h.01'],
        ['admin.books.index', 'admin.books.*', 'الكتب', 'M4 4h6a2 2 0 012 2 2 2 0 012-2h6v15h-6a2 2 0 00-2 2 2 2 0 00-2-2H4zM12 6v15'],
        ['admin.orders.index', 'admin.orders.*', 'الطلبيات', 'M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6'],
        ['admin.reports', 'admin.reports', 'التقارير', 'M4 20V10M10 20V4M16 20v-7M22 20H2'],
        ['admin.wallets', 'admin.wallets*', 'المحافظ', 'M3 6h15v3h3v11H3zM16 14h.01'],
    ];
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ $ar ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ __('المكتبة') }}</title>
    <link href="{{ asset($ar ? 'css/bootstrap.rtl.min.css' : 'css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dashboard.css') }}?v=6" rel="stylesheet">
</head>
<body>
<div class="admin-shell">
    @auth
    <aside class="admin-sidebar" id="sidebar">
        <div class="admin-brand">
            <span class="brand-mark"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h6a2 2 0 012 2 2 2 0 012-2h6v15h-6a2 2 0 00-2 2 2 2 0 00-2-2H4zM12 6v15"/></svg></span>
            <span class="brand-text">Smart Library<small>{{ $ar ? 'لوحة الإدارة' : 'Admin panel' }}</small></span>
            <button type="button" class="menu-btn" aria-label="Menu" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
        </div>
        <div class="side-body">
            <nav>
                @foreach ($links as [$route, $pattern, $label, $icon])
                    <a href="{{ route($route) }}" @class(['side-link', 'active' => request()->routeIs($pattern)])>
                        <span class="side-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg></span>{{ __($label) }}
                    </a>
                @endforeach
            </nav>
            <div class="side-footer">
                <div class="side-user">
                    <span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <span>{{ auth()->user()->name }}<small>{{ $ar ? 'مدير المكتبة' : 'Library admin' }}</small></span>
                </div>
                <div class="lang-switch">
                    <a href="{{ route('admin.lang', 'ar') }}" @class(['active' => $ar])>العربية</a>
                    <a href="{{ route('admin.lang', 'en') }}" @class(['active' => ! $ar])>English</a>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="logout-btn">{{ __('تسجيل الخروج') }}</button>
                </form>
            </div>
        </div>
    </aside>
    @endauth
    <div class="admin-main">
        <header class="topbar">
            <div class="page-title"><small>Smart Library</small><strong>@yield('title')</strong></div>
            @auth
            <div class="top-user">
                <span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                <span>{{ auth()->user()->name }}</span>
            </div>
            @else
            <a class="lang-btn" href="{{ route('admin.lang', $ar ? 'en' : 'ar') }}">{{ $ar ? 'English' : 'العربية' }}</a>
            @endauth
        </header>
        @yield('content')
    </div>
</div>
<script>
    // كبسة بأي مكان بالسطر بتفتح تفاصيله، إلا على الأزرار والحقول
    document.addEventListener('click', function (event) {
        const row = event.target.closest('tr[data-href]');

        if (! row || event.target.closest('a, button, input, select, textarea, label, form') || String(window.getSelection())) return;

        if (event.ctrlKey || event.metaKey) window.open(row.dataset.href, '_blank');
        else window.location.href = row.dataset.href;
    });
</script>
</body>
</html>
