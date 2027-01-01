<?php

use App\Models\Page;
use App\Models\Currency;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

if (!function_exists('uploadDisk')) {
    /** Name of the disk that holds user uploads (see config/filesystems.php 'uploads'). */
    function uploadDisk()
    {
        return config('filesystems.uploads', 'public');
    }
}

if (!function_exists('uploadUrl')) {
    /** Public URL of an uploaded file, on the local public disk or the Cloud bucket. */
    function uploadUrl($path)
    {
        if ($path == null || $path === '') {
            return asset('assets/images/no-image.png');
        }
        $path = ltrim($path, '/');
        $disk = uploadDisk();
        if ($disk === 'public') {
            return asset('storage/' . $path);
        }
        try {
            return \Illuminate\Support\Facades\Storage::disk($disk)->url($path);
        } catch (\Throwable $e) {
            return asset('storage/' . $path);
        }
    }
}

if (!function_exists('uploadExists')) {
    /** Whether an uploaded file exists. Remote buckets are not checked, to avoid a network call per image. */
    function uploadExists($path)
    {
        if ($path == null || $path === '') {
            return false;
        }
        $disk = uploadDisk();
        if ($disk !== 'public') {
            return true;
        }
        return \Illuminate\Support\Facades\Storage::disk('public')->exists(ltrim($path, '/'));
    }
}

if (!function_exists('imageRecover')) {

    function imageRecover($path)
    {
        if (!uploadExists($path)) {
            return asset('dist/img/default-150x150.png');
        }

        return uploadUrl($path);
    }
}

if (!function_exists('imageRecoverNull')) {

    function imageRecoverNull($path)
    {
        if (!uploadExists($path)) {
            return 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=';
        }

        return uploadUrl($path);
    }
}


if (!function_exists('docRecover')) {

    function docRecover($path)
    {
        if (!uploadExists($path)) {
            return null;
        }

        return uploadUrl($path);
    }
}

if (!function_exists('terms')) {

    function terms()
    {
        return Page::where('status', 1)
            ->where('title', 'like', '%term%')
            ->first();
    }
}

if (!function_exists('writeConfig')) {
    function writeConfig($key, $value)
    {
        config(['system.' . $key => $value]);
        $fp = fopen(base_path() . '/config/system.php', 'w');
        fwrite($fp, '<?php return ' . var_export(config('system'), true) . ';');
        fclose($fp);

        return @$value;
    }
}

if (!function_exists('readConfig')) {
    function readConfig($key)
    {
        return @config('system.' . $key);
    }
}

if (!function_exists('assetImage')) {

    function assetImage($path)
    {
        if ($path == null) {
            return asset('assets/images/nofav.png');
        }
        
        // Remove leading slash if present
        $path = ltrim($path, '/');
        
        if (!file_exists(public_path($path))) {
            return asset('assets/images/nofav.png');
        }

        return asset($path);
    }
}

if (!function_exists('slugify')) {

    function slugify($text)
    {
        return Str::slug($text);
    }
}

if (!function_exists('snakeToTitle')) {

    function snakeToTitle($text)
    {
        return Str::title(Str::snake(Str::studly($text), ' '));
    }
}

if (!function_exists('nullImg')) {

    function nullImg()
    {
        return "data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=";
    }
}
if (!function_exists('currency')) {
    function currency()
    {
        return Cache::remember('default_currency', 60 * 24, function () {
            return Currency::where('active', true)->first();
        });
    }
}

if (!function_exists('demoUserCheck')) {
    function demoUserCheck($email = null)
    {
        if ($email == 'demo@qtecsolution.net') {
            return true;
        }
        return false;
    }
}
