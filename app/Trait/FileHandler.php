<?php

namespace App\Trait;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class FileHandler
{
    public function uploader($file, $path, $width, $height)
    {
        $file_name = time() . "_" . uniqid() . "_" . $file->getClientOriginalName();
        $storingPath = storage_path() . "/app" . $path . "/" . $file_name;

        if (!file_exists($path)) {
            Storage::makeDirectory($path);
        }

        Image::make($file->getRealPath())->resize($width, $height, function ($constraint) {
            $constraint->aspectRatio();
        })->save($storingPath);

        // Remove Public from link
        return substr($path . "/" . $file_name, 8);
    }

    public function uploadToPublic($file, $path = "/assets/images")
    {
        $file_name = time() . "_" . uniqid() . "_" . $file->getClientOriginalName();
        $storingPath = public_path() . $path . "/" . $file_name;

        if (!file_exists($path)) {
            Storage::makeDirectory($path);
        }

        Image::make($file->getRealPath())->resize(null, 400, function ($constraint) {
            $constraint->aspectRatio();
        })->save($storingPath);

        return $path . "/" . $file_name;
    }

    public function securePublicUnlink($path)
    {
        $absolute_path = public_path($path);

        if (file_exists($absolute_path) && is_file($absolute_path)) {
            unlink($absolute_path);
            return true;
        } else {
            return false;
        }
    }

    public function secureUnlink($path)
    {
        if ($path == null || $path === '') {
            return false;
        }

        $disk = config('filesystems.uploads', 'public');

        // Files on a Cloud bucket (or any non-local disk)
        if ($disk !== 'public') {
            try {
                return Storage::disk($disk)->delete(ltrim($path, '/'));
            } catch (\Throwable $e) {
                \Log::warning('Could not delete upload ' . $path . ': ' . $e->getMessage());
                return false;
            }
        }

        $deleted = false;
        $absolute_path = storage_path() . '/app/public/' . $path;

        if (file_exists($absolute_path) && is_file($absolute_path)) {
            unlink($absolute_path);
            $deleted = true;
        }

        // Also remove from public/storage/ (Azure workaround)
        $public_path = public_path('storage/' . $path);
        if (file_exists($public_path) && is_file($public_path)) {
            unlink($public_path);
            $deleted = true;
        }

        return $deleted;
    }

    public function fileUploadAndGetPath($file, $path = "/public/media/others", $file_name = null)
    {
        $file_name = $file_name ?? time() . "_" . $file->getClientOriginalName();

        // Strip leading '/public' since paths are stored relative to the disk root
        $diskPath = ltrim(preg_replace('#^/public#', '', $path), '/');
        $relativePath = $diskPath . '/' . $file_name;

        $disk = config('filesystems.uploads', 'public');

        // Cloud bucket: store there and we are done (survives deployments)
        if ($disk !== 'public') {
            $file->storeAs($diskPath, $file_name, $disk);
            return $relativePath;
        }

        $file->storeAs($diskPath, $file_name, 'public');

        // Also copy to public/storage/ for hosts without symlinks (Azure)
        $sourcePath = storage_path('app/public/' . $relativePath);
        $destPath = public_path('storage/' . $relativePath);
        $destDir = dirname($destPath);
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }
        if (file_exists($sourcePath) && realpath($sourcePath) !== realpath($destPath)) {
            copy($sourcePath, $destPath);
        }

        // Return path relative to the disk root (e.g. 'media/medicines/filename.jpg')
        return $relativePath;
    }
}
