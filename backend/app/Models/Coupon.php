<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'type', 'value', 'expiration', 'usage_limit', 'vendor_id', 'is_active'
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
