<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function digitalProductOrders()
    {
        return $this->hasMany(DigitalProductOrder::class);
    }

    public function gameOrders()
    {
        return $this->hasMany(GameOrder::class);
    }

    public function gameRents()
    {
        return $this->hasMany(GameRent::class);
    }
}
