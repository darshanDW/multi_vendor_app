<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $cart = $user->cart ?? [];
        return response()->json(['cart' => $cart]);
    }

    public function add(Request $request)
    {
        try{
            $user = Auth::user();
        $cart = $user->cart ?? [];
        $cart[] = $request->input('product_id');
        $user->cart = $cart;
        $user->save();
        return response()->json(['message' => 'Product added to cart']);
        
        }catch(\Exception $e){
            return response()->json(['error' => 'Failed to add product to cart: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $cart = $request->input('cart');
        $user->cart = $cart;
        $user->save();
        return response()->json(['message' => 'Cart updated']);
    }

    public function remove(Request $request)
    {
        $user = Auth::user();
        $cart = $user->cart ?? [];
        $productId = $request->input('product_id');
        $user->cart = array_diff($cart, [$productId]);
        $user->save();
        return response()->json(['message' => 'Product removed from cart']);
    }
}
