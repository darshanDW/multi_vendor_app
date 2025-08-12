<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class LogController extends Controller
{
    public function index() {
        // Example: Return dummy logs
        $logs = [
            ['action' => 'login', 'user' => 'admin', 'timestamp' => now()],
            ['action' => 'approve_vendor', 'user' => 'admin', 'timestamp' => now()],
        ];
        return response()->json($logs);
    }
}
