<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $books = Book::with('category')
            ->when($search !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%")))
            ->when($request->query('category'), fn ($query, $id) => $query->where('category_id', $id))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.books.index', ['books' => $books, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return $this->form(new Book());
    }

    public function store(Request $request)
    {
        $book = Book::create($this->validated($request));

        return redirect()->route('admin.books.show', $book)->with('success', 'تمت إضافة الكتاب.');
    }

    public function show(Book $book)
    {
        return view('admin.books.show', ['book' => $book->load('category')]);
    }

    public function edit(Book $book)
    {
        return $this->form($book);
    }

    public function update(Request $request, Book $book)
    {
        $book->update($this->validated($request));

        return redirect()->route('admin.books.show', $book)->with('success', 'تم حفظ التعديلات.');
    }

    public function destroy(Book $book)
    {
        // كتاب ضمن طلبية ما بينحذف حتى يبقى سجل الطلبيات سليم
        if ($book->orderItems()->exists()) {
            return back()->withErrors(['book' => 'لا يمكن حذف كتاب موجود ضمن طلبية.']);
        }

        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'تم حذف الكتاب.');
    }

    private function form(Book $book)
    {
        return view('admin.books.form', ['book' => $book, 'categories' => Category::orderBy('name')->get()]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'quantity'    => ['required', 'integer', 'min:0'],
            'price'       => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
