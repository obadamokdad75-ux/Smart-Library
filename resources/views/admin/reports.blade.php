@extends('admin.layout')
@section('title', 'التقارير')
@section('content')
<main class="container pb-5">
    <h1 class="h4 mb-3">التقارير</h1>
    @include('admin.messages')

    <div class="book-card p-3 mb-4 table-responsive">
        <h2 class="h5">أكثر الكتب استعارة</h2>
        <table class="table mb-0">
            <thead><tr><th>الكتاب</th><th>المؤلف</th><th>عدد النسخ</th></tr></thead>
            <tbody>
            @forelse ($topBooks as $book)
                <tr><td>{{ $book->title }}</td><td>{{ $book->author }}</td><td>{{ $book->total }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-secondary">لا توجد بيانات.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="book-card p-3 table-responsive">
        <h2 class="h5">الطلبيات والإيرادات</h2>
        <p>المدفوع: <strong>{{ number_format($paid) }}</strong> ل.س — غير المدفوع: <strong>{{ number_format($unpaid) }}</strong> ل.س</p>
        <table class="table mb-0">
            <thead><tr><th>الحالة</th><th>الدفع</th><th>عدد الطلبيات</th><th>المبلغ</th></tr></thead>
            <tbody>
            @forelse ($summary as $row)
                <tr>
                    <td>{{ $statuses[$row->status] ?? $row->status }}</td>
                    <td>{{ $row->payment_status === 'paid' ? 'مدفوع' : 'غير مدفوع' }}</td>
                    <td>{{ $row->orders_count }}</td>
                    <td>{{ number_format($row->amount) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-secondary">لا توجد طلبيات.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection
