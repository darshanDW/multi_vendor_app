<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        // Example: Fetch announcements from DB (replace with real queries)
        $announcements = [
            ['message' => 'Festival Sale: Up to 50% off!', 'type' => 'sale'],
            ['message' => 'Free shipping on orders above ₹999', 'type' => 'info']
        ];
        return response()->json([
            'announcements' => $announcements
        ]);
    }
}
