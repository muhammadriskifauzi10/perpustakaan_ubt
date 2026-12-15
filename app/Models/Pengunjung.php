<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengunjung extends Model
{
    protected $table = 'pengunjung';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'tanggal_berkunjung',
        'waktu_berkunjung',
        'identifier',
        'name',
        'email',
        'unit_id',
        'type',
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
