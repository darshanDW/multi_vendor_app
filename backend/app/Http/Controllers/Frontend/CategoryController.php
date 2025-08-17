<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Fetch categories from DB (replace with real queries)
        $categories = [
            'Hampers', 'Bouquets', 'Custom Gifts', 'Clothing', 'Local Crafts', 'Festival Specials'
        ];
        return response()->json([
            'categories' => $categories
        ]);
    }
}
