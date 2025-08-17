<?php
namespace App\Http\Controllers\Integrated;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function email(Request $request)
    {
        // Send email (use Laravel Mail)
        // \Mail::to($request->input('email'))->send(new OrderNotification($order));
        return response()->json(['status' => 'email sent']);
    }

    public function sms(Request $request)
    {
        // Send SMS (use SMS gateway API)
        return response()->json(['status' => 'sms sent']);
    }
}