<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'vendor_id', 'status', 'total', 'customization_id', 'delivery_date', 'delivery_address', 'payment_method', 'tracking_id', 'is_gift', 'sender_info', 'receiver_info', 'coupon_id', 'is_anonymous'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
