<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseMethod extends Model
{
    use HasFactory;

    // Kolom isi massal
    protected $fillable = ['nama', 'status'];

    // Ambil metode aktif
    public static function activeNames(): array
    {
        $names = static::where('status', 'aktif')->orderBy('nama')->pluck('nama')->all();

        return $names !== [] ? $names : Product::CLASS_FORMATS;
    }
}
