<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Menyimpan gambar unggahan ke disk "public" (public/storage/...) dan memperkecil
 * gambar besar agar website tetap ringan. Format asli dipertahankan.
 */
class ImageUploader
{
    public static function store(UploadedFile $file, string $folder, int $maxWidth = 1600): string
    {
        $folder = trim($folder, '/').'/'.now()->format('Y/m');
        // Ekstensi dari isi file (bukan nama file) dan hanya format gambar yang diizinkan.
        $ext = strtolower((string) $file->guessExtension());
        $ext = $ext === 'jpeg' ? 'jpg' : $ext;
        abort_unless(in_array($ext, ['jpg', 'png', 'webp', 'gif'], true), 422, 'Format gambar tidak diizinkan.');
        $name = $folder.'/'.Str::uuid().'.'.$ext;

        try {
            if (in_array($ext, ['jpg', 'png', 'webp'], true) && extension_loaded('gd')) {
                $manager = new ImageManager(new Driver);
                $image = $manager->read($file->getRealPath());
                if ($image->width() > $maxWidth) {
                    $image->scaleDown(width: $maxWidth);
                }
                $encoded = match ($ext) {
                    'png' => $image->toPng(),
                    'webp' => $image->toWebp(82),
                    default => $image->toJpeg(82),
                };
                Storage::disk('public')->put($name, (string) $encoded);

                return $name;
            }
        } catch (\Throwable $e) {
            report($e);
        }

        Storage::disk('public')->putFileAs(dirname($name), $file, basename($name));

        return $name;
    }

    public static function delete(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
