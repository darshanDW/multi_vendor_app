<?php
namespace App\Http\Controllers\Integrated;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class LogisticsController extends Controller
{
    public function checkPincode(Request $request)
    {
        $pincode = $request->input('pincode');
        // Example: Check if pincode is serviceable (replace with real logic/API)
        $serviceable = in_array($pincode, ['110001', '560001', '400001']); // Example pincodes
        return response()->json([
            'pincode' => $pincode,
            'available' => $serviceable
        ]);
    }

    public function trackOrder(Request $request)
    {
        $orderId = $request->input('order_id');
        $order = Order::find($orderId);
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }
        // Example: Replace with real logistics API call
        return response()->json([
            'order_id' => $orderId,
            'status' => $order->status,
            'tracking_id' => $order->tracking_id
        ]);
    }
}