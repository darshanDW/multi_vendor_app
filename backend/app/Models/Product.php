<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id', 'title', 'description', 'price', 'stock', 'is_customizable', 'wrap_options', 'delivery_dates', 'images', 'category', 'tags', 'is_active'
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
