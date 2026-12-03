<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $table = 'media';
    protected $guarded = [];

    protected $appends = ['src', 'thumb_src'];

    public function getSrcAttribute(): ?string
    {
        return $this->path ? '/storage/' . ltrim($this->path, '/') : $this->url;
    }

    public function getThumbSrcAttribute(): ?string
    {
        return $this->thumb ? '/storage/' . ltrim($this->thumb, '/') : $this->src;
    }

    /** Where this file is referenced (CMS documents, microsites, product galleries). */
    public function usages(): array
    {
        $needle = $this->path ?: $this->url;
        if (!$needle) return [];
        $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], json_encode($needle, JSON_UNESCAPED_SLASHES) ? trim(json_encode($needle, JSON_UNESCAPED_SLASHES), '"') : $needle) . '%';
        $out = [];
        foreach (SiteContent::where('draft', 'like', $like)->orWhere('published', 'like', $like)->get() as $d) {
            $out[] = 'Document: ' . $d->key;
        }
        foreach (Product::where('microsite', 'like', $like)->orWhere('microsite_draft', 'like', $like)->orWhere('og_image', $needle)->get(['id', 'name']) as $p) {
            $out[] = 'Product: ' . $p->name;
        }
        foreach (\App\Models\ProductImage::where('image', $needle)->with('product:id,name')->get() as $pi) {
            $out[] = 'Product image: ' . ($pi->product->name ?? '#' . $pi->product_id);
        }
        return array_values(array_unique($out));
    }
}
