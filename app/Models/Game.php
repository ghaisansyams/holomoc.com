<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $table = 'games';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function gameImages()
    {
        return $this->hasMany(GameImage::class);
    }
}
