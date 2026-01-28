<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class ReviewController extends Controller
{
    public function store(Request $request)
{
    if (!auth()->check()) {
        return redirect()->back()->with('error', 'Please login to submit a review.');
    }

    $request->validate([
        'book_id' => 'required|exists:books,id',
        'rating'  => 'required|integer|between:1,5',
        'comment' => 'nullable|string|max:1000',
    ]);

    $book = Book::findOrFail($request->book_id);

    $book->addReview(
        rating: $request->rating,
        comment: $request->comment,
        userId: auth()->id()  
    );

    return redirect()->back()->with('success', 'Thank you for your review!');
}
}