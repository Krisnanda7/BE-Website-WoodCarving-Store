<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable = [
        'name',
        'category_id',
        'price',
        'description',
        'thumbnail',
        'gallery',
    ];

    protected $casts = [
        'gallery' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    protected $appends = ['thumbnail_url', 'gallery_urls'];

    public function getThumbnailUrlAttribute()  
    {
        if (!$this->thumbnail) return null;

        return asset('storage/' . $this->thumbnail);
    }

    public function getGalleryUrlsAttribute()
    {
        if (!$this->gallery) return [];

        return collect($this->gallery)->map(function ($item) {
            return asset('storage/' . $item);
        });
}

}
