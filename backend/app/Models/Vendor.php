<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'business_name', 'kyc_docs', 'status', 'contact', 'delivery_zones', 'logo', 'banner', 'payment_details', 'is_active'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
