<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'uuid',
        'related_id',
        'related_type',
        'title',
        'description',
        'alt_text',
        'file_name',
        'original_name',
        'path',
        'url',
        'thumb_path',
        'thumb_url',
        'mime_type',
        'extension',
        'size',
        'media_type',
        'width',
        'height',
        'thumb_width',
        'thumb_height',
        'sort_order',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    protected $attributes = [
        'status' => true,
        'media_type' => 'image',
        'sort_order' => 0,
    ];

    protected $appends = [
        'image_url',
    ];

    protected static function booted()
    {
        static::creating(function ($media) {

            if (empty($media->uuid)) {
                $media->uuid = (string) Str::uuid();
            }
        });
    }

    public function related(): MorphTo
    {
        return $this->morphTo();
    }

    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->path)) {
            return null;
        }

        return Storage::url($this->path);
    }
}
