<?php

namespace App\Traits;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

trait ModelEvents
{
    public static function bootModelEvents()
    {
        // Auto UUID on create
        static::creating(function (Model $model) {
            if ($model->isFillable('uuid') && empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }

            // Auto timestamps (if not disabled)
            if ($model->timestamps) {
                $now = now();

                if (empty($model->created_at)) {
                    $model->created_at = $now;
                }

                $model->updated_at = $now;
            }
        });

        // Auto update timestamp
        static::updating(function (Model $model) {
            if ($model->timestamps) {
                $model->updated_at = now();
            }
        });

        // Handle soft delete
        static::deleting(function (Model $model) {
            if (in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive($model))) {
                $model->deleted_at = now();
            }
        });
    }
}