<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $table = 'sections';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function categories()
    {
        return $this->hasMany(Category::class);
    }
}
