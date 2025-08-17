<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GiftFinderController extends Controller
{
    public function quiz(Request $request)
    {
        // Example: Gift finder quiz logic
        return response()->json(['suggested_products' => []]);
    }
}
