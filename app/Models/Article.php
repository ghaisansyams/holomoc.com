<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'articles';
    protected $primaryKey = 'id';
    use \App\Models\Concerns\Translatable;

    protected $translatable = ['name', 'summary', 'description', 'seo_title', 'seo_description'];
    protected $guarded = [];
    protected $casts = ['translations' => 'array', 'published_at' => 'datetime'];

    public function scopeLive($q)
    {
        return $q->where('status', 1)->where('article_status', 1);
    }

    public function articleImages()
    {
        return $this->hasMany(ArticleImage::class);
    }

    public function articleVideos()
    {
        return $this->hasMany(ArticleVideo::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'article_tags', 'article_id', 'tag_id');
    }
}
