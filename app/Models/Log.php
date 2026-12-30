<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Log extends Model
{
    // Nama tabel database
    protected $table = 'log';

    // Kolom isi massal
    protected $fillable = [
        'id_user',
        'activity',
    ];

    // Relasi pelaku aktivitas
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Catat aktivitas baru
    public static function record(?int $userId, string $activity): void
    {
        if ($userId === null || ! Schema::hasTable('log')) {
            return;
        }

        static::create([
            'id_user' => $userId,
            'activity' => Str::limit($activity, 255, ''),
        ]);
    }
}
