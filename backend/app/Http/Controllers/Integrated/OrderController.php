<?php
namespace App\Http\Controllers\Integrated;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customization;

class OrderController extends Controller
{
    public function customize(Request $request)
    {
        // Validate and create a customization for an order
        $orderId = $request->input('order_id');
        $customization = Customization::create([
            'order_id' => $orderId,
            'message' => $request->input('message'),
            'wrap_type' => $request->input('wrap_type'),
            'photo' => $request->input('photo'),
            'delivery_date' => $request->input('delivery_date'),
            'status' => 'pending'
        ]);
        return response()->json(['status' => 'customized', 'customization' => $customization]);
    }
}