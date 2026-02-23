<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function socialMedia()
    {
        return $this->hasMany(SocialMedia::class);
    }
}