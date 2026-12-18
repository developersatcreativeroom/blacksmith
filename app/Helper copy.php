<?php

namespace App;

use App\Models\TestPackage;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Helper
{


    public static function generateChecksum($message)
    {
        try {
            $key = config('healthians.checksum_key');
            if (empty($key)) {
                return [
                    'success' => false,
                    'checksum' => null,
                    'error' => 'Checksum key missing in .env (HEALTHIANS_CHECKSUM_KEY).'
                ];
            }
            if (is_array($message)) {
                $message = json_encode($message);
            }

            if ($message === null) {
                $message = '';
            }

            if (!is_string($message)) {
                return [
                    'success' => false,
                    'checksum' => null,
                    'error' => 'Checksum message must be a string.'
                ];
            }
            $checksum = @hash_hmac('sha256', $message, $key);

            if (!$checksum) {
                return [
                    'success' => false,
                    'checksum' => null,
                    'error' => 'Checksum generation failed internally.'
                ];
            }

            return [
                'success'  => true,
                'checksum' => $checksum,
                'error'    => null
            ];
        } catch (\Throwable $e) {
            Log::error('Checksum Error: ' . $e->getMessage());

            return [
                'success'  => false,
                'checksum' => null,
                'error'    => $e->getMessage()
            ];
        }
    }


    public static function getTestPackages($id = null, $limit = null, $order = 'desc')
{
    $query = TestPackage::query()
        ->with('details')
        ->where('is_active', 1)
        ->orderBy('created_at', $order);

    // If an ID is provided, fetch only that specific package
    if ($id) {
        $query->where('id', $id);
    }

    // Apply limit only if fetching multiple packages
    if ($limit && !$id) {
        $query->limit($limit);
    }

    $packages = $query->get();

    return $packages->map(function ($package) {
        return [
            'id'               => $package->id,
            'uuid'             => $package->uuid,
            'test_name'        => $package->test_name,
            'slug'             => $package->slug,
            'image'            => $package->image,
            'provided_by'      => $package->provided_by,
            'product_type'     => $package->product_type,
            'product_type_id'  => $package->product_type_id,
            'deal_id'          => $package->deal_id,
            'city_name'        => $package->city_name,
            'city_id'          => $package->city_id,
            'price'            => $package->price,
            'mrp'              => $package->mrp,
            'discount'         => $package->discount,
            'savings'          => $package->savings,
            'hlt_share'        => $package->hlt_share,
            'is_active'        => $package->is_active,
            'created_at'       => $package->created_at,
            'updated_at'       => $package->updated_at,
            'details'          => $package->details ? [
                'id'               => $package->details->id,
                'uuid'             => $package->details->uuid,
                'name'             => $package->details->name,
                'description'      => $package->details->description,
                'is_fasting'       => $package->details->is_fasting,
                'fasting'          => $package->details->fasting,
                'fasting_hours'    => $package->details->fasting_hours,
                'fasting_display'  => $package->details->fasting_display,
                'reporting_time'   => $package->details->reporting_time,
                'gender'           => $package->details->gender,
                'age_group'        => $package->details->age_group,
                'test_count'       => $package->details->test_count,
                'constituents'     => $package->details->constituents,
                'status'           => $package->details->status,
                'source_type'      => $package->details->source_type,
                'is_active'        => $package->details->is_active,
                'created_at'       => $package->details->created_at,
                'updated_at'       => $package->details->updated_at,
            ] : null,
        ];
    });
}


    // public static function getTestPackages($limit = null, $order = 'desc')
    // {
    //     $query = TestPackage::query()
    //         ->with('details')
    //         ->where('is_active', 1)
    //         ->orderBy('created_at', $order);

    //     if ($limit) {
    //         $query->limit($limit);
    //     }

    //     $packages = $query->get();

    //     return $packages->map(function ($package) {
    //         return [
    //             'id'               => $package->id,
    //             'uuid'             => $package->uuid,
    //             'test_name'        => $package->test_name,
    //             'slug'             => $package->slug,
    //             'image'            => $package->image,
    //             'provided_by'      => $package->provided_by,
    //             'product_type'     => $package->product_type,
    //             'product_type_id'  => $package->product_type_id,
    //             'deal_id'          => $package->deal_id,
    //             'city_name'        => $package->city_name,
    //             'city_id'          => $package->city_id,
    //             'price'            => $package->price,
    //             'mrp'              => $package->mrp,
    //             'discount'         => $package->discount,
    //             'savings'          => $package->savings,
    //             'hlt_share'        => $package->hlt_share,
    //             'is_active'        => $package->is_active,
    //             'created_at'       => $package->created_at,
    //             'updated_at'       => $package->updated_at,
    //             'details'          => $package->details ? [
    //                 'id'               => $package->details->id,
    //                 'uuid'             => $package->details->uuid,
    //                 'name'             => $package->details->name,
    //                 'description'      => $package->details->description,
    //                 'is_fasting'       => $package->details->is_fasting,
    //                 'fasting'          => $package->details->fasting,
    //                 'fasting_hours'    => $package->details->fasting_hours,
    //                 'fasting_display'  => $package->details->fasting_display,
    //                 'reporting_time'   => $package->details->reporting_time,
    //                 'gender'           => $package->details->gender,
    //                 'age_group'        => $package->details->age_group,
    //                 'test_count'       => $package->details->test_count,
    //                 'constituents'     => $package->details->constituents,
    //                 'status'           => $package->details->status,
    //                 'source_type'      => $package->details->source_type,
    //                 'is_active'        => $package->details->is_active,
    //                 'created_at'       => $package->details->created_at,
    //                 'updated_at'       => $package->details->updated_at,
    //             ] : null,
    //         ];
    //     });
    // }



    /**
     * Check if route(s) are active
     */
    public static function isActive(string|array $routes, string $class = 'active'): string
    {
        foreach ((array) $routes as $route) {
            if (Route::is($route)) {
                return $class;
            }
        }
        return '';
    }

    /**
     * Check if parent route(s) are active (for menus)
     */
    public static function isParentActive(string|array $routes, string $class = 'active open'): string
    {
        foreach ((array) $routes as $route) {
            if (Route::is($route)) {
                return $class;
            }
        }
        return '';
    }


    public static function getAllCities()
    {
        try {

            $filePath = public_path('assets/cities.json');

            // If file not exists
            if (!file_exists($filePath)) {
                return [
                    'metro_cities' => [],
                    'other_cities' => []
                ];
            }

            // Cache for 24 hours (improves performance)
            return cache()->remember('header_cities', 86400, function () use ($filePath) {

                $json = file_get_contents($filePath);
                $data = json_decode($json, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    return [
                        'metro_cities' => [],
                        'other_cities' => []
                    ];
                }

                return [
                    'metro_cities' => $data['metro_cities'] ?? [],
                    'other_cities' => $data['other_cities'] ?? []
                ];
            });

        } catch (\Exception $e) {

            return [
                'metro_cities' => [],
                'other_cities' => []
            ];
        }
    }

    public static function getAllPackageTypes()
{
    try {

        $filePath = public_path('assets/package_types.json');

        // If file not exists
        if (!file_exists($filePath)) {
            return [];
        }

        // Cache for 24 hours
        return cache()->remember('package_types', 86400, function () use ($filePath) {

            $json = file_get_contents($filePath);
            $data = json_decode($json, true);

            // Invalid JSON
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
                return [];
            }

            return $data;
        });

    } catch (\Exception $e) {

        return [];
    }
}


    /**
     * Read JSON data from a public file
     */
    public static function readJSONData(string $filename): array
    {
        // Go outside laravel/ folder to domain root
        $path = base_path('/public/' . ltrim($filename, '/'));

        // dd($path);

        if (!File::exists($path)) {
            return [];
        }

        $json = File::get($path);
        $data = json_decode($json, true);

        return $data['authors'] ?? [];
    }

    /**
     * Upload an image to storage
     */
    // public static function uploadImage(
    //     $file,
    //     $model,
    //     string $columnName,
    //     string $directory,
    //     string $uuid,
    //     bool $isColumn = false,
    //     bool $createThumbnail = false,
    //     string $oldFile = null,
    //     bool $deleteOld = true,
    //     string $username = null
    // ): ?string {
    //     try {
    //         if (!$file) {
    //             throw new \Exception('File is NULL');
    //         }

    //         $folder = $directory . '/' . $uuid;

    //         // Ensure folder exists
    //         if (!Storage::disk('public')->exists($folder)) {
    //             Storage::disk('public')->makeDirectory($folder);
    //         }

    //         // Filename logic (first 4 of username or random)
    //         $name = $username
    //             ? strtolower(substr($username, 0, 4))
    //             : strtolower(Str::random(4));

    //         $extension = $file->getClientOriginalExtension();
    //         $filename  = $name . '.' . $extension;
    //         $filePath  = $folder . '/' . $filename;



    //         // Delete old file if exists
    //         if ($deleteOld && Storage::disk('public')->exists($filePath)) {
    //             Storage::disk('public')->delete($filePath);

    //             if ($createThumbnail) {
    //                 Storage::disk('public')->delete(self::getThumbPath($filePath));
    //             }
    //         }

    //         // Store original image
    //         $stored = Storage::disk('public')->put($filePath, File::get($file));
    //         if (!$stored) {
    //             throw new \Exception('Storage put failed');
    //         }

    //         // Create thumbnail
    //         if ($createThumbnail) {
    //             $thumbPath = storage_path('app/public/' . self::getThumbPath($filePath));

    //             // Ensure thumbnail folder exists
    //             $thumbDir = pathinfo($thumbPath, PATHINFO_DIRNAME);
    //             if (!File::exists($thumbDir)) {
    //                 File::makeDirectory($thumbDir, 0755, true);
    //             }

    //             Image::open($file->getRealPath())
    //                 ->resize(320, 320)
    //                 ->save($thumbPath);
    //         }

    //         // Save to DB


    //         if ($isColumn) {
    //             $model->{$columnName} = $filename;
    //             $model->save();
    //         } else {
    //             $model->create([$columnName => $filename]);
    //         }

    //         return $filename;
    //     } catch (\Throwable $e) {
    //         report($e);
    //         return null;
    //     }
    // }


    public static function uploadImage(
        $image,
        $model,
        $directory,
        $isDirectoryID,
        $operation,
        $columnName,
        $isColumn = false,
        $isThumb = false,
        $deletePrevImage = true,
        $subFolderID = false
    ) {
        try {

            if (!$image) {
                throw new \Exception("Image file is missing.");
            }

            $mime = $image->getMimeType();

            if ($mime === 'image/jpeg') {
                $extension = '.jpg';
            } elseif ($mime === 'image/png') {
                $extension = '.png';
            } elseif ($mime === 'image/webp') {
                $extension = '.webp';
            } else {
                $extension = '.' . $image->getClientOriginalExtension();
            }

            $saveName = md5(time() . rand(10, 1000)) . $extension;

            $finalDirectory = 'blogs';

            if ($isDirectoryID) {
                $rowIDFolder = $subFolderID ? $subFolderID : $model->id;
                $finalDirectory = 'blogs/' . $rowIDFolder;
            }

            if ($operation === 'update' && $deletePrevImage) {
                $old = $model->{$columnName} ?? null;

                if ($old) {
                    Storage::disk('public')->delete($finalDirectory . '/' . $old);
                    @unlink(public_path('storage/' . $finalDirectory . '/' . $old));

                    if ($isThumb) {
                        Storage::disk('public')->delete($finalDirectory . '/thumb/' . $old);
                        @unlink(public_path('storage/' . $finalDirectory . '/thumb/' . $old));
                    }
                }
            }

            /* Save original */
            Storage::disk('public')->put($finalDirectory . '/' . $saveName, File::get($image));

            $storagePath = storage_path('app/public/' . $finalDirectory . '/' . $saveName);
            $publicDir   = public_path('storage/' . $finalDirectory);
            $publicPath  = $publicDir . '/' . $saveName;

            if (!file_exists($publicDir)) {
                mkdir($publicDir, 0777, true);
            }

            copy($storagePath, $publicPath);

            /* VERIFY file exists in both places */
            if (!file_exists($storagePath) || !file_exists($publicPath)) {
                throw new \Exception("Image upload failed: file not found in both storage locations.");
            }

            /* Thumbnail */
            if ($isThumb) {

                if (!Storage::disk('public')->exists($finalDirectory . '/thumb')) {
                    Storage::disk('public')->makeDirectory($finalDirectory . '/thumb');
                }

                $srcPath = $image->getRealPath();
                list($width, $height, $type) = getimagesize($srcPath);

                switch ($type) {
                    case IMAGETYPE_JPEG:
                        $src = imagecreatefromjpeg($srcPath);
                        break;
                    case IMAGETYPE_PNG:
                        $src = imagecreatefrompng($srcPath);
                        break;
                    case IMAGETYPE_WEBP:
                        $src = imagecreatefromwebp($srcPath);
                        break;
                    default:
                        throw new \Exception("Unsupported image type.");
                }

                $thumbSize = 320;
                $thumb = imagecreatetruecolor($thumbSize, $thumbSize);

                if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_WEBP) {
                    imagecolortransparent($thumb, imagecolorallocatealpha($thumb, 0, 0, 0, 127));
                    imagealphablending($thumb, false);
                    imagesavealpha($thumb, true);
                }

                imagecopyresampled(
                    $thumb,
                    $src,
                    0,
                    0,
                    0,
                    0,
                    $thumbSize,
                    $thumbSize,
                    $width,
                    $height
                );

                $thumbStoragePath = storage_path('app/public/' . $finalDirectory . '/thumb/' . $saveName);
                $thumbPublicDir   = public_path('storage/' . $finalDirectory . '/thumb');
                $thumbPublicPath  = $thumbPublicDir . '/' . $saveName;

                if (!file_exists($thumbPublicDir)) {
                    mkdir($thumbPublicDir, 0777, true);
                }

                switch ($type) {
                    case IMAGETYPE_JPEG:
                        imagejpeg($thumb, $thumbStoragePath, 80);
                        break;
                    case IMAGETYPE_PNG:
                        imagepng($thumb, $thumbStoragePath);
                        break;
                    case IMAGETYPE_WEBP:
                        imagewebp($thumb, $thumbStoragePath, 80);
                        break;
                }

                copy($thumbStoragePath, $thumbPublicPath);

                /* VERIFY thumb exists in both places */
                if (!file_exists($thumbStoragePath) || !file_exists($thumbPublicPath)) {
                    throw new \Exception("Thumbnail upload failed: file not found in both storage locations.");
                }

                imagedestroy($thumb);
                imagedestroy($src);
            }

            if ($isColumn) {
                $model->{$columnName} = $saveName;
                $model->save();
            } else {
                $model->create([$columnName => $saveName]);
            }

            return $saveName;
        } catch (\Throwable $e) {
            throw new \Exception("Image upload error: " . $e->getMessage());
        }
    }




    /**
     * Delete an image
     */
    public static function deleteImage(string $filePath, bool $deleteThumbnail = false): void
    {
        Storage::disk('public')->delete($filePath);
        if ($deleteThumbnail) {
            Storage::disk('public')->delete(self::getThumbPath($filePath));
        }
    }

    /**
     * Get thumbnail path for an image
     */
    private static function getThumbPath(string $filePath): string
    {
        $parts = pathinfo($filePath);
        return $parts['dirname'] . '/thumb/' . $parts['basename'];
    }
}
