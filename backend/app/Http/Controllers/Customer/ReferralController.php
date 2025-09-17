<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ReferralController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        return response()->json(['referral_code' => $user->referral_code]);
    }

    public function share(Request $request)
    {
        $user = Auth::user();
        // Dummy logic for sharing referral
        return response()->json(['message' => 'Referral shared', 'code' => $user->referral_code]);
    }
}
