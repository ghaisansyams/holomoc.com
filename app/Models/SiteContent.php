<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteContent extends Model
{
    protected $guarded = [];
    protected $casts = ['draft' => 'array', 'published' => 'array', 'published_at' => 'datetime'];

    /** True when the draft differs from what is live. */
    public function hasUnpublishedChanges(): bool
    {
        return $this->draft !== null && $this->draft !== $this->published;
    }
}
