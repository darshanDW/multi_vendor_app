<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Customization;

class CustomizationController extends Controller
{
    public function index()
    {
        return response()->json(Customization::all());
    }

    public function override($id)
    {
        $customization = Customization::findOrFail($id);
        $customization->status = 'overridden';
        $customization->save();
        return response()->json(['message' => 'Customization overridden']);
    }
}