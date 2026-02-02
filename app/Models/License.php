<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    protected $table = 'licenses';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function gameOrder()
    {
        return $this->belongsTo(GameOrder::class, 'game_order_id');
    }
}
