<?php

declare(strict_types=1);

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait HandlesImageUpload
{
    private const UPLOAD_SUBDIR = 'images/uploads';

    private const UPLOAD_PREFIX = '/images/uploads/upload-';

    /**
     * Simpan gambar unggahan ke direktori public/images/uploads dan kembalikan path publiknya.
     */
    protected function storeImage(UploadedFile $file): string
    {
        $directory = public_path(self::UPLOAD_SUBDIR);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $fileName = 'upload-'.time().'-'.Str::random(6).'.'.$extension;
        $file->move($directory, $fileName);

        return '/'.self::UPLOAD_SUBDIR.'/'.$fileName;
    }

    /**
     * Hapus gambar hasil upload. Aset bawaan seeder (/images/merch/...) tetap dipertahankan.
     */
    protected function deleteImage(?string $path): void
    {
        if ($path === null || ! str_starts_with($path, self::UPLOAD_PREFIX)) {
            return;
        }

        $safeFileName = basename($path);
        $fullPath = public_path(self::UPLOAD_SUBDIR.'/'.$safeFileName);

        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }
}
