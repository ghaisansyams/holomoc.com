<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalProductImage extends Model
{
    protected $table = 'digital_product_images';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function digitalProduct()
    {
        return $this->belongsTo(DigitalProduct::class, 'digital_product_id');
    }
}
