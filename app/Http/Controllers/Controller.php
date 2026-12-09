<?php

namespace App\Http\Controllers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

abstract class Controller
{
    protected function simpanUpload(UploadedFile $file, string $folder): string
    {
        $dir = public_path('uploads/' . trim($folder, '/'));
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'png');
        $name = Str::uuid()->toString() . '.' . $ext;
        $file->move($dir, $name);

        return 'uploads/' . trim($folder, '/') . '/' . $name;
    }

    protected function hapusUpload(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/')) {
            return;
        }

        $full = public_path($path);
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
