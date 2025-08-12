<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class AuthController extends Controller
{
    public function login(Request $request) {
        // Dummy login

        $email = $request->input('email');
        $password = $request->input('password');
        Log::info('Login attempt', ['email' => $email, 'password' => $password]);

        if ($email === 'admin@example.com' && $password === 'admin123') {
            return response()->json(['token' => 'dummy-token']);
        }
        return response()->json(['error' => 'Invalid credentials'], 401);
    }
}
