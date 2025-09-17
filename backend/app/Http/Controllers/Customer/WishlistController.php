<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\User;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $wishlist = $user->wishlist ?? [];
        return response()->json(['wishlist' => $wishlist]);
    }

  public function add(Request $request)
{
    try { 
        $user = Auth::user();

        $productId = $request->input('product_id');

        // Example dummy logic for wishlist
        $wishlist = $user->wishlist ?? [];
        $wishlist[] = $productId;
        $user->wishlist = $wishlist;
        $user->save();

        return response()->json(['message' => 'Product added to wishlist']);
    } catch (\Exception $e) {   // <-- FIXED here
        return response()->json([
            'error' => 'Failed to add product to wishlist: ' . $e->getMessage()
        ], 500);
    }
}


    public function remove(Request $request)
    {
        $user = Auth::user();
        $productId = $request->input('product_id');
        $wishlist = $user->wishlist ?? [];
        $user->wishlist = array_diff($wishlist, [$productId]);
        $user->save();
        return response()->json(['message' => 'Product removed from wishlist']);
    }
}
