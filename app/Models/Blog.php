<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Blog extends Model
{
    use SoftDeletes;

    protected $table = 'blogs';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
       'uuid', 'title', 'slug', 'blog_category_id', 'author', 'post_date', 'event_start_date', 'event_end_date', 'venue', 'city', 'state', 'country', 'booth_no', 'image', 'banner_image', 'gallery', 'event_website', 'brochure', 'sort_order', 'featured', 'short_description', 'description', 'seo_title', 'seo_description', 'seo_keywords', 'cta_first_title', 'cta_first_url', 'cta_last_title', 'cta_last_url', 'faqs', 'type', 'is_active',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'post_date' => 'date',
        'faqs'      => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Default attribute values
     */
    protected $attributes = [
        'is_active' => 1,
    ];

    /**
     * Booted model events
     */
    protected static function booted()
    {
        static::creating(function ($blog) {

            // Auto-generate UUID
            if (empty($blog->uuid)) {
                $blog->uuid = (string) Str::uuid();
            }

            // Auto-generate slug (SEO-friendly)
            if (empty($blog->slug) && !empty($blog->title)) {
                $blog->slug = Str::slug($blog->title);
            }
        });
    }

    /**
     * Category relationship
     */
    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    /**
     * Scope: Only published blogs (SEO & performance)
     */
    public function scopePublished($query)
    {
        return $query->where('is_active', 1);
    }

    /**
     * SEO Title accessor
     */
    public function getSeoTitleAttribute($value)
    {
        return $value ?: $this->title;
    }

    /**
     * SEO Description accessor
     */
    public function getSeoDescriptionAttribute($value)
    {
        return $value ?: Str::limit(strip_tags($this->short_description), 160);
    }
}
