<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalProductOrder extends Model
{
    protected $table = 'digital_product_orders';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function digitalProduct()
    {
        return $this->belongsTo(DigitalProduct::class, 'digital_product_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
