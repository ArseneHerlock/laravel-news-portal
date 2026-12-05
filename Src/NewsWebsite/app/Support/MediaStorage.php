<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorage
{
    public static function diskName(): string
    {
        $configured = (string) config('filesystems.default', 'public');

        return $configured === 'local' ? 'public' : $configured;
    }

    public static function upload(UploadedFile $file, string $directory): string
    {
        $disk = self::diskName();
        $storedPath = $file->store($directory, $disk);

        if ($disk === 'public') {
            return 'storage/'.$storedPath;
        }

        return Storage::disk($disk)->url($storedPath);
    }

    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (str_starts_with($path, 'storage/uploads/')) {
            Storage::disk('public')->delete(Str::after($path, 'storage/'));

            return;
        }

        $baseUrl = rtrim((string) config('filesystems.disks.s3.url', ''), '/');
        if ($baseUrl !== '' && str_starts_with($path, $baseUrl.'/')) {
            $relativePath = Str::after($path, $baseUrl.'/');
            Storage::disk('s3')->delete($relativePath);
        }
    }
}
