<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipments';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function games()
    {
        return $this->belongsToMany(Game::class, 'game_equipments');
    }
}
