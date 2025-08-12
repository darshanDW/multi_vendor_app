<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class ReviewController extends Controller
{
    public function index() {
        $reviews = \App\Models\Review::all();
        return response()->json($reviews);
    }

    public function moderate($id) {
        $review = \App\Models\Review::findOrFail($id);
        $review->status = 'moderated';
        $review->save();
        return response()->json(['message' => 'Review moderated']);
    }
}
