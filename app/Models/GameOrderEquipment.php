<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameOrderEquipment extends Model
{
    protected $table = 'game_order_equipments';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function gameOrder()
    {
        return $this->belongsTo(GameOrder::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
