<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function section()
    {
        return $this->hasOneThrough(
            Section::class,
            Category::class,
            'id',
            'id',
            'category_id',
            'section_id',
        );
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    
    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }
}