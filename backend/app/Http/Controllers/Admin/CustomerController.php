<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class CustomerController extends Controller
{
    public function index() {
        // List all customers (role = customer)
        $customers = \App\Models\User::where('role', 'customer')->get();
        return response()->json($customers);
    }

    public function suspend($id) {
        $customer = \App\Models\User::findOrFail($id);
        $customer->status = 'suspended';
        $customer->save();
        return response()->json(['message' => 'Customer suspended']);
    }
}
