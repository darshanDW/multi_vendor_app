<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CmsController extends Controller
{
    public function index() {
        // Dummy CMS pages
        $pages = [
            ['slug' => 'about', 'content' => 'About us page'],
            ['slug' => 'faq', 'content' => 'FAQ page'],
        ];
        return response()->json($pages);
    }

    public function update(Request $request) {
        // Dummy update
        return response()->json(['message' => 'CMS page updated']);
    }
}
