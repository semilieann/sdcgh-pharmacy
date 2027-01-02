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
        // Only changed values are stored, so the others keep following config/system.php
        if (config('system.' . $key) === $value) {
            return $value;
        }

        config(['system.' . $key => $value]);

        try {
            \Illuminate\Support\Facades\DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'updated_at' => now()]
            );
        } catch (\Illuminate\Database\QueryException $e) {
            // The site_settings table is not there yet: keep the value in the file, until the next deployment
            \Log::warning('Setting ' . $key . ' saved to config/system.php only: ' . $e->getMessage());
            file_put_contents(config_path('system.php'), '<?php return ' . var_export(config('system'), true) . ';');
        }

        return $value;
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
        
        // Uploaded in the admin, so it is on the uploads disk and not in public/
        if (str_starts_with($path, 'media/')) {
            return uploadExists($path) ? uploadUrl($path) : asset('assets/images/nofav.png');
        }

        if (!file_exists(public_path($path))) {
            return asset('assets/images/nofav.png');
        }

        return asset($path);
    }
}

if (!function_exists('pdfImage')) {
    /** Image source for a PDF, which cannot load pictures from a web address. */
    function pdfImage($path)
    {
        $path = ltrim((string) $path, '/');

        if (!str_starts_with($path, 'media/')) {
            return public_path($path);
        }

        try {
            $content = \Illuminate\Support\Facades\Storage::disk(uploadDisk())->get($path);
        } catch (\Throwable $e) {
            $content = null;
        }

        if (!$content) {
            return '';
        }

        $type = str_ends_with(strtolower($path), '.svg')
            ? 'image/svg+xml'
            : (new \finfo(FILEINFO_MIME_TYPE))->buffer($content);

        return 'data:' . $type . ';base64,' . base64_encode($content);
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
