<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'badge',
        'icon',
        'short_description',
        'card_image',
        'hero_image',
        'overview_title',
        'overview_content',
        'highlights',
        'features',
        'process_steps',
        'faqs',
        'gallery_images',
        'template_style',
        'cta_title',
        'cta_subtitle',
        'cta_button_text',
        'meta_title',
        'meta_description',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'features' => 'array',
            'process_steps' => 'array',
            'faqs' => 'array',
            'gallery_images' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Service $service) {
            if (blank($service->slug)) {
                $service->slug = Str::slug($service->title);
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->active()->where('is_featured', true);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }
}
