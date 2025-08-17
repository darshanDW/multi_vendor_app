<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        // Example: Fetch blog posts from DB (replace with real queries)
        $posts = [
            ['title' => 'Gift Ideas for Diwali', 'excerpt' => 'Best gifts for Diwali...', 'image' => 'diwali.jpg'],
            ['title' => 'How to Choose a Bouquet', 'excerpt' => 'Tips for bouquets...', 'image' => 'bouquet.jpg']
        ];
        return response()->json([
            'posts' => $posts
        ]);
    }
}
