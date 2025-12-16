<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PortfolioItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'portfolio_category_id',
        'title',
        'slug',
        'short_description',
        'description',
        'event_date',
        'location',
        'cover_image_path',
        'is_featured',
        'is_active',
    ];
    protected static function booted()
    {
        static::saving(function (PortfolioItem $item) {
            if (blank($item->slug)) {
                $item->slug = Str::slug($item->title);
            }
        });
    }
    public function category()
    {
        return $this->belongsTo(PortfolioCategory::class, 'portfolio_category_id');
    }

    public function images()
    {
        return $this->hasMany(PortfolioImage::class);
    }
}
