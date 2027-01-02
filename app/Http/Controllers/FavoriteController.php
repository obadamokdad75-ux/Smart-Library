<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $books = $request->user()->favoriteBooks()->with('category')->withAvg('ratings', 'stars')->withCount('ratings')->get()->makeHidden('pivot');

        return response()->json(['book_ids' => $books->pluck('id'), 'books' => $books]);
    }

    public function toggle(Request $request, Book $book)
    {
        $result = $request->user()->favoriteBooks()->toggle($book->id);

        return response()->json(['is_favorite' => count($result['attached']) > 0]);
    }
}
