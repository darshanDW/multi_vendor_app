<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class OrderController extends Controller
{
    // List all orders for the customer
    public function index(Request $request)
    {
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)->get();
        return response()->json(['orders' => $orders]);
    }

    // Show details for a specific order
    public function show($id)
    {
        $user = Auth::user();
        $order = Order::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        return response()->json(['order' => $order]);
    }

    // Track order status (dummy logic)
    public function track($id)
    {
        $user = Auth::user();
        $order = Order::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        // Here you would call logistics API for real tracking
        return response()->json(['order_id' => $id, 'status' => $order->status, 'tracking' => 'In transit (demo)']);
    }

    // Checkout (place order)
    public function checkout(Request $request)
    {
       try{
         $user = Auth::user();
        // Validate and process order (dummy logic)
        $order = Order::create([
            'user_id' => $user->id,
           'vendor_id' => $request->input('vendor_id'),
            'cart' => json_encode($user->cart ?? []),
            'address' => $request->input('address'),
            'customization' => $request->input('customization'),
            'payment_method' => $request->input('payment_method'),
            'status' => 'Confirmed',
        ]);
        // Clear cart after order
        $user->cart = [];
        $user->save();
        return response()->json(['message' => 'Order placed successfully', 'order' => $order]);
       }catch(
        \Exception $e){
            return response()->json(['error' => 'Failed to place order: ' . $e->getMessage()], 500);
       }
       
    }
}
