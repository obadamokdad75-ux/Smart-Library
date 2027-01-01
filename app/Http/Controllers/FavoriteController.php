<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(['book_ids' => $request->user()->favoriteBooks()->pluck('books.id')]);
    }

    public function toggle(Request $request, Book $book)
    {
        $result = $request->user()->favoriteBooks()->toggle($book->id);

        return response()->json(['is_favorite' => count($result['attached']) > 0]);
    }
}
