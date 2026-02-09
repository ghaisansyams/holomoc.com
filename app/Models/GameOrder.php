<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameOrder extends Model
{
    protected $table = 'game_orders';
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

    public function license()
    {
        return $this->hasOne(License::class, 'game_order_id');
    }

    public function orderEquipments()
    {
        return $this->hasMany(GameOrderEquipment::class);
    }

    // Calculate equipment total on-the-fly
    public function getEquipmentTotalAttribute()
    {
        return $this->orderEquipments->sum(function ($equipment) {
            return (int) $equipment->equipment_price * $equipment->quantity;
        });
    }

    // Calculate grand total on-the-fly using package pricing
    public function getGrandTotalAttribute()
    {
        // Package price = game + equipment
        $packagePrice = (int) $this->price + $this->equipment_total;
        // Grand total = package price × quantity
        return $packagePrice * $this->quantity;
    }
}
