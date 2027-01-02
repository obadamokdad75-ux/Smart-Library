<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookRating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $data = $request->validate(['stars' => ['required', 'integer', 'min:1', 'max:5']]);

        $received = $request->user()->orders()
            ->whereIn('status', ['delivered', 'returned'])
            ->whereHas('items', fn ($query) => $query->where('book_id', $book->id))
            ->exists();

        abort_unless($received, 403, 'You can only rate a book you have received');

        BookRating::updateOrCreate(
            ['user_id' => $request->user()->id, 'book_id' => $book->id],
            ['stars' => $data['stars']]
        );

        return response()->json([
            'stars'             => (int) $data['stars'],
            'ratings_avg_stars' => round((float) $book->ratings()->avg('stars'), 1),
            'ratings_count'     => $book->ratings()->count(),
        ]);
    }
}
