<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'articles';
    protected $primaryKey = 'id';
    protected $guarded = [];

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
