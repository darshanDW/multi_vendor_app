<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json(Order::all());
    }

    public function assignVendor($id, Request $request)
    {
        $order = Order::findOrFail($id);
        $order->vendor_id = $request->input('vendor_id');
        $order->save();
        return response()->json(['message' => 'Vendor assigned to order']);
    }
}