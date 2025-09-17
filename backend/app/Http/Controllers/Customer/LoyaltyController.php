<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoyaltyController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        return response()->json(['loyalty_points' => $user->loyalty_points ?? 0]);
    }

    public function redeem(Request $request)
    {
        $user = Auth::user();
        $points = $request->input('points');
        if ($user->loyalty_points >= $points) {
            $user->loyalty_points -= $points;
            $user->save();
            return response()->json(['message' => 'Points redeemed', 'remaining' => $user->loyalty_points]);
        }
        return response()->json(['error' => 'Not enough points'], 400);
    }
}
