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

    public function gameVideos()
    {
        return $this->hasMany(GameVideo::class);
    }

    public function equipments()
    {
        return $this->belongsToMany(Equipment::class, 'game_equipments');
    }

    public function gameEquipments()
    {
        return $this->hasMany(GameEquipment::class);
    }

    public function images()
    {
        return $this->hasMany(GameImage::class);
    }

    public function gameOrders()
    {
        return $this->hasMany(GameOrder::class, 'game_id');
    }

    public function gameRents()
    {
        return $this->hasMany(GameRent::class, 'game_id');
    }
}
