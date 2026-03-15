<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'review' => 'required|string|max:1000',
        ]);

        Review::create([
            'name' => $request->name,
            'review' => $request->review,
        ]);

        return response()->json(['message' => 'Відгук додано!']);
    }

    public function index()
    {
        $reviews = Review::latest()->get();
        return response()->json($reviews); 
    }

    public function adminReviews()
{
    $reviews = Review::latest()->get();
    return view('admin.reviews.index', compact('reviews'));
}

    public function destroy($id)
    {
        $review = Review::find($id);
        if ($review) {
            $review->delete();
        }
        return redirect()->route('admin.reviews.index')->with('success', 'Відгук успішно видалено');
    }
}
