<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function index() {
        $subscribers = [
            ['email' => 'user1@example.com'],
            ['email' => 'user2@example.com'],
        ];
        return response()->json($subscribers);
    }

    public function send(Request $request) {
        // Dummy send
        return response()->json(['message' => 'Newsletter sent']);
    }
}
