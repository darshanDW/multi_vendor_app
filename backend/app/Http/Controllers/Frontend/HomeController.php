<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch featured products and banners from DB (replace with real queries)
        $featuredProducts = \App\Models\Product::where('is_active', true)->take(8)->get();
        $banners = [
            ['image' => 'banner1.jpg', 'link' => '/shop'],
            ['image' => 'banner2.jpg', 'link' => '/offers']
        ];
        return response()->json([
            'featured_products' => $featuredProducts,
            'banners' => $banners,
            'message' => 'Welcome to Tanique!'
        ]);
    }
}
