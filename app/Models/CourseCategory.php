<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseCategory extends Model
{
    use HasFactory;

    // Kolom isi massal
    protected $fillable = ['nama', 'status'];

    // Ambil kategori aktif
    public static function activeNames(): array
    {
        $names = static::where('status', 'aktif')->orderBy('nama')->pluck('nama')->all();

        return $names !== [] ? $names : Product::CATEGORIES;
    }
}
