<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CmsController extends Controller
{
    public function show($slug)
    {
        // Example: Fetch CMS page from DB (replace with real queries)
        $pages = [
            'about' => 'About Us content...',
            'terms' => 'Terms & Conditions...',
            'privacy' => 'Privacy Policy...'
        ];
        $content = $pages[$slug] ?? 'Page not found.';
        return response()->json([
            'slug' => $slug,
            'content' => $content
        ]);
    }
}
