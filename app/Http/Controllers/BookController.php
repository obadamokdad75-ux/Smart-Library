<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string', 'max:255'],
            'quantity'    => ['required', 'integer', 'min:0'],
            'price'       => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('books', 'public');
        }

        $book = Book::create($data);

        return response()->json([
            'message' => 'Book created successfully',
            'book'    => $book->load('category'),
        ], 201);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $books = Book::with('category')
            ->withAvg('ratings', 'stars')
            ->withCount('ratings')
            ->when($search !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%")
                ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"))))
            ->latest()
            ->get();

        return response()->json(['books' => $books], 200);
    }

    public function show(Book $book)
    {
        return response()->json([
            'book' => $book->load('category')->loadAvg('ratings', 'stars')->loadCount('ratings'),
        ], 200);
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'title'       => ['sometimes', 'required', 'string', 'max:255'],
            'author'      => ['sometimes', 'required', 'string', 'max:255'],
            'quantity'    => ['sometimes', 'required', 'integer', 'min:0'],
            'price'       => ['sometimes', 'required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }

            $data['cover_image'] = $request->file('cover_image')
                ->store('books', 'public');
        }

        $book->update($data);

        return response()->json([
            'message' => 'Book updated successfully',
            'book'    => $book->load('category'),
        ], 200);
    }

    public function destroy(Book $book)
    {
        if ($book->orderItems()->exists()) {
            return response()->json(['message' => 'Cannot delete a book that is part of an order'], 422);
        }

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return response()->json([
            'message' => 'Book deleted successfully',
        ], 200);
    }
}
