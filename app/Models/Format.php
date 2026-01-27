<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Format extends Model
{
    protected $table = 'formats';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function digitalProducts()
    {
        return $this->hasMany(DigitalProduct::class);
    }
}
