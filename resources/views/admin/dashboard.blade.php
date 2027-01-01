@extends('admin.layout')
@section('title', 'الرئيسية')

@section('content')
<main class="container py-5">
    <div class="book-card p-4">
        <h1 class="h4">أهلاً {{ auth()->user()->name }}</h1>
        <p class="text-secondary">تم تسجيل الدخول. أقسام التصنيفات والكتب والطلبيات ستضاف هنا.</p>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn btn-outline-secondary">تسجيل الخروج</button>
        </form>
    </div>
</main>
@endsection
