<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'meta_title',
        'meta_description',
        'hero_badge',
        'hero_title',
        'hero_subtitle',
        'hero_cta_text',
        'hero_cta_url',
        'hero_secondary_cta_text',
        'hero_secondary_cta_url',
        'hero_image',
        'section_1_title',
        'section_1_subtitle',
        'section_1_content',
        'section_1_image',
        'section_2_title',
        'section_2_subtitle',
        'section_2_content',
        'section_2_image',
        'extra_data',
    ];

    protected function casts(): array
    {
        return [
            'extra_data' => 'array',
        ];
    }

    public static function forSlug(string $slug): ?self
    {
        return static::where('slug', $slug)->first();
    }
}
