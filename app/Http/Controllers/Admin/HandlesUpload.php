<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait HandlesUpload
{
    protected array $imageRules = ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

    protected array $messages = [
        'required' => ':attribute wajib diisi.',
        'max.string' => ':attribute maksimal :max karakter.',
        'min.string' => ':attribute minimal :min karakter.',
        'image' => ':attribute harus berupa gambar.',
        'mimes' => ':attribute harus berformat :values.',
        'max.file' => 'Ukuran :attribute maksimal :max KB.',
        'uploaded' => ':attribute gagal diupload. Pastikan ukurannya di bawah 2 MB.',
        'digits' => ':attribute harus :digits digit angka.',
        'regex' => 'Format :attribute tidak valid.',
    ];

    protected array $names = [
        'title' => 'Judul', 'content' => 'Isi artikel', 'name' => 'Nama',
        'description' => 'Deskripsi', 'items' => 'Daftar item', 'image' => 'Gambar',
        'tagline' => 'Tagline', 'about' => 'Tentang', 'vision' => 'Visi', 'mission' => 'Misi',
        'founded_year' => 'Tahun berdiri', 'address' => 'Alamat', 'phone' => 'Nomor telepon',
        'website' => 'Website', 'nib' => 'NIB', 'sppkp' => 'SPPKP',
    ];

    protected function upload(UploadedFile $file): string
    {
        $filename = Str::uuid().'.'.$file->extension();
        $file->move(public_path('uploads'), $filename);

        return 'uploads/'.$filename;
    }

    protected function removeFile(?string $path): void
    {
        // Hanya file hasil upload yang dihapus, foto bawaan di assets tetap ada
        if ($path && str_starts_with($path, 'uploads/')) {
            File::delete(public_path($path));
        }
    }

    protected function uniqueSlug(string $model, string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'data';
        $slug = $base;
        $i = 2;

        while ($model::where('slug', $slug)->where('id', '!=', $ignoreId ?? 0)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
