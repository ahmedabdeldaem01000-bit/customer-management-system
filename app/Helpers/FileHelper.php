<?php

namespace App\Helpers;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class FileHelper
{
    /**
     * Uploaded files live on the public disk, but demo content and avatars can
     * point at an absolute URL. Return those untouched instead of prefixing
     * them with storage/.
     */
    private static function resolve(?string $path, string $fallback)
    {
        if (! isset($path) || $path === '') {
            return asset($fallback);
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return asset('storage/' . $path);
    }

    public static function userimage(?string $path = null)
    {
        return self::resolve($path, 'site/images/user.png');
    }
    public static function truncateDescription($description, $words = 10)
    {
        return Str::words($description, $words, '...');
    }

    public static function authorimage(?string $path = null)
    {
        return self::resolve($path, 'site/Style/image/img/oo.jpg');
    }

    public static function articleimage(?string $path = null)
    {
        return self::resolve($path, 'site/Style/image/post.jpg');
    }

    public static function categoryimage(?string $path = null)
    {
        return self::resolve($path, 'site/Style/image/categories/landing.jpg');
    }

    public static function deleteimage($image)
    {
        if ($image) {
            Storage::disk('public')->delete($image);
        }
    }
}
