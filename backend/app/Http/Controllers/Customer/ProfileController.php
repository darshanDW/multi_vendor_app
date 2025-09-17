<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        return response()->json(['profile' => $user]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $user->update($request->only(['name', 'email', 'phone', 'address']));
        return response()->json(['message' => 'Profile updated', 'profile' => $user]);
    }

    public function newsletter(Request $request)
    {
        // Dummy logic for newsletter status
        $user = Auth::user();
        return response()->json(['subscribed' => $user->newsletter_subscribed ?? false]);
    }

    public function subscribeNewsletter(Request $request)
    {
        $user = Auth::user();
        $user->newsletter_subscribed = true;
        $user->save();
        return response()->json(['message' => 'Subscribed to newsletter']);
    }
}
