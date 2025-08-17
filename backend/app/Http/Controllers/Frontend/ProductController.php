<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Fetch products from DB (replace with real queries)
        $products = \App\Models\Product::where('is_active', true)->get();
        return response()->json([
            'products' => $products
        ]);
    }

    public function show($id)
    {
        // Fetch product details from DB
        $product = \App\Models\Product::find($id);
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        return response()->json([
            'product' => $product
        ]);
    }
}
