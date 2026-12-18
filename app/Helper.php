<?php

namespace App;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class Helper
{

    /**
     * Build a URL for a stored file path that already includes the
     * "storage/" prefix (e.g. values saved via Helper::uploadFile()).
     */
    public static function fileUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        return url($path);
    }

    /**
     * Build a URL for a path relative to storage (e.g. Media::$path,
     * which is stored without the "storage/" prefix).
     */
    public static function storageUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        return asset('storage/' . $path);
    }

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

    public static function createDirectory($path)
    {
        if (!file_exists($path)) {

            mkdir($path, 0777, true);

        }

        return $path;
    }
    
    public static function uploadFile(
    $file,
    $directory,
    $uuid = null,
    $model = null,
    $column = 'image',
    $multiple = false
) {

    $directory = $uuid
        ? $directory . '/' . $uuid
        : $directory;

    // Create destination folder
    $destination = public_path('storage/' . $directory);

    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true);
    }

    if ($multiple) {

        $uploadedFiles = [];

        foreach ($file as $singleFile) {

            $filename = time() . '_' . Str::random(10) . '.' .
                $singleFile->getClientOriginalExtension();

            $singleFile->move($destination, $filename);

            $uploadedFiles[] = 'storage/' . $directory . '/' . $filename;
        }

        if ($model && $column) {
            $model->$column = json_encode($uploadedFiles);
            $model->save();
        }

        return $uploadedFiles;

    } else {

        $filename = time() . '_' . Str::random(10) . '.' .
            $file->getClientOriginalExtension();

        $file->move($destination, $filename);

        $filePath = 'storage/' . $directory . '/' . $filename;

        if ($model && $column) {
            $model->$column = $filePath;
            $model->save();
        }

        return $filePath;
    }
}


// public static function uploadFile(
//     $file,
//     $directory,
//     $uuid = null,
//     $model = null,
//     $column = 'image',
//     $multiple = false
// ) {

//     $directory = $uuid
//         ? $directory . '/' . $uuid
//         : $directory;

//     if ($multiple) {

//         $uploadedFiles = [];

//         foreach ($file as $singleFile) {

//             $filename = time() . '_' . Str::random(10) . '.' .
//                 $singleFile->getClientOriginalExtension();

//             $path = $singleFile->storeAs(
//                 $directory,
//                 $filename,
//                 'public'
//             );

//             $uploadedFiles[] = 'storage/' . $path;
//         }

//         if ($model && $column) {

//             $model->$column = json_encode($uploadedFiles);

//             $model->save();

//         }

//         return $uploadedFiles;

//     } else {

//         $filename = time() . '_' . Str::random(10) . '.' .
//             $file->getClientOriginalExtension();

//         $path = $file->storeAs(
//             $directory,
//             $filename,
//             'public'
//         );

//         $filePath = 'storage/' . $path;

//         if ($model && $column) {

//             $model->$column = $filePath;

//             $model->save();

//         }

//         return $filePath;

//     }
// }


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
}