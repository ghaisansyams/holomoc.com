<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    use \App\Models\Concerns\Translatable;

    protected $translatable = ['name', 'tagline', 'summary', 'description', 'seo_title', 'seo_description'];
    protected $guarded = [];
    protected $casts = ['translations' => 'array', 'tags' => 'array', 'microsite' => 'array', 'microsite_draft' => 'array', 'featured' => 'boolean', 'published_at' => 'datetime'];

    /** Visible on the public site: not deleted and published. */
    public function scopeLive($q)
    {
        return $q->where('status', 1)->where('publish_status', 'published');
    }

    /** Key visual: first uploaded image, else generated placeholder art. */
    public function coverUrl(string $variant = 'card'): string
    {
        $img = $this->images->first();
        return $img ? \App\Support\Cms::img($img->image) : \App\Support\Art::url(\App\Support\Art::kindFor($this->category?->section?->slug), $this->slug, $variant);
    }

    public function url(): string
    {
        return route('product-detail', [$this->category->section->slug, $this->category->slug, $this->slug]);
    }

    public function hasUnpublishedChanges(): bool
    {
        return $this->microsite_draft !== null && $this->microsite_draft !== $this->microsite;
    }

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