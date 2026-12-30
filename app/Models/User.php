<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // Daftar role pengguna
    public const ROLES = [
        'admin',
        'owner',
        'kasir',
        'instruktur',
        'user',
        'peserta',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'gmail',
        'no_wa',
        'nama',
        'role',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Konversi tipe kolom
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi profil instruktur
    public function instruktur(): HasOne
    {
        return $this->hasOne(Instruktur::class, 'id_user');
    }
}
