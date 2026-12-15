<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'sso_id',
        'identifier',
        'name',
        'role_id',
        'username',
        'slug',
        'email',
        'unit_id',
        'type',
        'photo',
        'email_verified_at',
        'password',
        'status',
    ];

    /**
     * Daftar jenis pengguna berdasarkan kolom type.
     */
    public static function getTypes(): array
    {
        return [
            1 => 'Dosen',
            2 => 'Staff',
            3 => 'Mahasiswa',
            4 => 'Alumni',
            5 => 'Akun Fungsional/Lembaga/Non-Individu',
            6 => 'Dosen Luar',
        ];
    }

    /**
     * Mengambil nama jenis pengguna.
     */
    public function getTypeNameAttribute(): string
    {
        return self::getTypes()[$this->type] ?? 'Tidak Diketahui';
    }
}
