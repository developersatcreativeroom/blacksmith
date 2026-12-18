<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class MediaController extends Controller
{
    public static function upload(
        UploadedFile $file,
        int $relatedId,
        string $relatedType,
        string $folder = 'uploads',
        array $extra = []
    ): Media {

        $mimeType     = $file->getMimeType();
        $size         = $file->getSize();
        $originalName = $file->getClientOriginalName();
        $extension    = strtolower($file->getClientOriginalExtension());

        $destinationPath = public_path('storage/' . $folder);

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $fileName = time() . '_' . Str::random(10) . '.' . $extension;

        $file->move($destinationPath, $fileName);

        $relativePath = $folder . '/' . $fileName;

        $fullPath = public_path('storage/' . $relativePath);

        $dimensions = @getimagesize($fullPath);

        $thumbPath = null;
        $thumbUrl = null;
        $thumbWidth = null;
        $thumbHeight = null;

        /*
        |--------------------------------------------------------------------------
        | Thumbnail Generation
        |--------------------------------------------------------------------------
        */
        if (
            ($extra['is_thumb'] ?? false) &&
            str_starts_with($mimeType, 'image/')
        ) {

            try {

                $thumbFolder = public_path('storage/' . $folder . '/thumb');

                if (!File::exists($thumbFolder)) {
                    File::makeDirectory($thumbFolder, 0755, true);
                }

                $thumbWidth = 150;
                $thumbHeight = 150;

                if (!empty($extra['thumb_size'])) {

                    preg_match(
                        '/(\d+)x(\d+)/i',
                        $extra['thumb_size'],
                        $matches
                    );

                    if (
                        isset($matches[1]) &&
                        isset($matches[2])
                    ) {
                        $thumbWidth = (int) $matches[1];
                        $thumbHeight = (int) $matches[2];
                    }
                }

                $thumbFileName = $fileName;

                $thumbFullPath = $thumbFolder . '/' . $thumbFileName;

                $manager = new ImageManager(new Driver());

                $image = $manager->read($fullPath);

                $image->cover($thumbWidth, $thumbHeight);

                $image->save($thumbFullPath);

                $thumbPath = $folder . '/thumb/' . $thumbFileName;

                $thumbUrl = asset('storage/' . $thumbPath);

                $thumbDimensions = @getimagesize($thumbFullPath);

                $thumbWidth = $thumbDimensions[0] ?? $thumbWidth;
                $thumbHeight = $thumbDimensions[1] ?? $thumbHeight;

            } catch (\Throwable $e) {

                report($e);

                $thumbPath = null;
                $thumbUrl = null;
                $thumbWidth = null;
                $thumbHeight = null;
            }
        }

        return Media::create([
            'uuid'          => (string) Str::uuid(),
            'related_id'    => $relatedId,
            'related_type'  => $relatedType,

            'title'         => $extra['title'] ?? null,
            'description'   => $extra['description'] ?? null,
            'alt_text'      => $extra['alt_text'] ?? null,

            'file_name'     => $fileName,
            'original_name' => $originalName,

            'path'          => $relativePath,
            'url'           => asset('storage/' . $relativePath),

            'thumb_path'    => $thumbPath,
            'thumb_url'     => $thumbUrl,
            'thumb_width'   => $thumbWidth,
            'thumb_height'  => $thumbHeight,

            'mime_type'     => $mimeType,
            'extension'     => $extension,
            'size'          => $size,

            'media_type'    => $extra['media_type'] ?? 'image',

            'width'         => $dimensions[0] ?? null,
            'height'        => $dimensions[1] ?? null,

            'sort_order'    => $extra['sort_order'] ?? 0,
            'status'        => $extra['status'] ?? true,
        ]);
    }

    public static function delete(Media $media): bool
    {
        try {

            if (!empty($media->path)) {

                $filePath = public_path('storage/' . $media->path);

                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
            }

            if (!empty($media->thumb_path)) {

                $thumbPath = public_path('storage/' . $media->thumb_path);

                if (File::exists($thumbPath)) {
                    File::delete($thumbPath);
                }
            }

            return $media->delete();

        } catch (\Throwable $e) {

            report($e);

            return false;
        }
    }
}