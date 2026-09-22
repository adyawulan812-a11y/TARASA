<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class ProductImageHelper
{
    public static function upload($file, $oldFile = null)
    {
        if (!$file) {
            return $oldFile;
        }

        // Nama file unik
        $filename = 'produk_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

        // Folder upload
        $path = public_path('uploads/products');

        // Buat folder kalau belum ada
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        // Hapus foto lama
        if ($oldFile && file_exists($path . '/' . $oldFile)) {
            unlink($path . '/' . $oldFile);
        }

        // Simpan file baru
        $file->move($path, $filename);

        return $filename;
    }

    public static function delete($file)
    {
        $path = public_path('uploads/products/' . $file);

        if ($file && file_exists($path)) {
            unlink($path);
        }
    }
}
