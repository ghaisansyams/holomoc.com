<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalProduct extends Model
{
    protected $table = 'digital_products';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function format()
    {
        return $this->belongsTo(Format::class, 'format_id');
    }

    public function digitalProductImages()
    {
        return $this->hasMany(DigitalProductImage::class, 'digital_product_id');
    }

    public function images()
    {
        return $this->hasMany(DigitalProductImage::class, 'digital_product_id');
    }

    public function orders()
    {
        return $this->hasMany(DigitalProductOrder::class, 'digital_product_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function hasFile()
    {
        return !empty($this->file) && file_exists(storage_path('app/public/' . $this->file));
    }

    public function getFileSizeAttribute()
    {
        if (!$this->hasFile()) {
            return null;
        }

        $bytes = filesize(storage_path('app/public/' . $this->file));
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getFileExtensionAttribute()
    {
        if (!$this->file) {
            return null;
        }

        return strtoupper(pathinfo($this->file, PATHINFO_EXTENSION));
    }
}
