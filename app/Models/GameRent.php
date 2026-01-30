<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameRent extends Model
{
    protected $table = 'game_rents';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id');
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
