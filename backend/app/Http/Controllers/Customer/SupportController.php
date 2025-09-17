<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        // Dummy logic for support ticket
        // You would save ticket to DB and notify support team
        return response()->json(['message' => 'Support ticket submitted', 'order_id' => $request->input('order_id'), 'query' => $request->input('query')]);
    }
}
