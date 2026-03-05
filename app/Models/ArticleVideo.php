<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleVideo extends Model
{
    protected $table = 'article_videos';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
