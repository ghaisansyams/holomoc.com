<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalProduct extends Model
{
    protected $table = 'digital_products';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function format()
    {
        return $this->belongsTo(Format::class, 'format_id');
    }

    public function digitalProductImages()
    {
        return $this->hasMany(DigitalProductImage::class);
    }
}
