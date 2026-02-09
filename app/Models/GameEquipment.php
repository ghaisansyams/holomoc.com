<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameEquipment extends Model
{
    protected $table = 'game_equipments';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
