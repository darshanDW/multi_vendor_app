<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Review;

class ReviewController extends Controller
{
    // Add a review
    public function store(Request $request)
    {
        $user = Auth::user();
        $review = Review::create([
            'user_id' => $user->id,
            'product_id' => $request->input('product_id'),
            'rating' => $request->input('rating'),
            'comment' => $request->input('comment'),
            'image' => $request->input('image'),
        ]);
        return response()->json(['message' => 'Review added', 'review' => $review]);
    }

    // Update a review
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $review = Review::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        $review->update($request->only(['rating', 'comment', 'image']));
        return response()->json(['message' => 'Review updated', 'review' => $review]);
    }
}
