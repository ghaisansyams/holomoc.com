<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $table = 'sections';
    protected $primaryKey = 'id';
    use \App\Models\Concerns\Translatable;

    protected $translatable = ['name', 'description'];
    protected $guarded = [];
    protected $casts = ['translations' => 'array'];

    public function categories()
    {
        return $this->hasMany(Category::class);
    }
}
