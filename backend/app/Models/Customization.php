<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customization extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'message', 'wrap_type', 'photo', 'delivery_date', 'vendor_response', 'alternate_suggestion', 'status'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
