<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        try{
            $user = Auth::user();
        $orders = Order::where('user_id', $user->id)->latest()->take(5)->get();
        return response()->json([
            'user' => $user,
            'recent_orders' => $orders,
        ]);
        }
        
        catch(exception $e){
            return response()->json(['error' => 'Failed to fetch dashboard data: ' . $e->getMessage()], 500);
        }
    }
}
