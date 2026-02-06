<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameVideo extends Model
{
    protected $table = 'game_videos';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id');
    }
}
