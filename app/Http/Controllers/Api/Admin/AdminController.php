<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

abstract class AdminController extends Controller
{
    /** Store an uploaded image under public/uploads and return its web path. */
    protected function uploadImage(UploadedFile $file, string $folder): string
    {
        $dir = public_path('uploads/' . $folder);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $name = now()->format('YmdHis') . '-' . Str::random(8) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $name);

        return '/uploads/' . $folder . '/' . $name;
    }

    protected function deleteUploadedFile(?string $path): void
    {
        if ($path && str_starts_with($path, '/uploads/')) {
            $full = public_path(ltrim($path, '/'));
            if (is_file($full)) {
                @unlink($full);
            }
        }
    }

    protected function clearPublicCache(): void
    {
        Cache::forget('public_courses');
        Cache::forget('public_notices');
        Cache::forget('public_regional_centers');
        Cache::forget('site_settings');
    }
}
