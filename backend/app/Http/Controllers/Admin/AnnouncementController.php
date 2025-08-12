<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index() {
        $announcements = [
            ['message' => 'Festival Sale!', 'active' => true],
            ['message' => 'New Vendor Joined!', 'active' => false],
        ];
        return response()->json($announcements);
    }

    public function store(Request $request) {
        // Dummy create
        return response()->json(['message' => 'Announcement created']);
    }
}
