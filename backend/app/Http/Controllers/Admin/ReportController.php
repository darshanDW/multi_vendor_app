<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function index() {
        // Example: Export orders as CSV
        $orders = \App\Models\Order::all();
        $csv = "id,customer_id,vendor_id,status\n";
        foreach ($orders as $order) {
            $csv .= "{$order->id},{$order->customer_id},{$order->vendor_id},{$order->status}\n";
        }
        return response($csv, 200)->header('Content-Type', 'text/csv');
    }
}
