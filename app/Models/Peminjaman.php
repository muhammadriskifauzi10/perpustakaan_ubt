<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjam';

    protected $fillable = [
        'no_transaksi',
        'identifier',
        'name',
        'no_hp',
        'email',
        'unit_id',
        'type',
        'tanggal_pinjam',
        'tanggal_kembali',
        'cancel_date',
        'operator_cancel',
        'return_date',
        'operator_return',
        'denda_real',
        'denda_edit',
        'status',
        'operator_id',
    ];

    public function detail()
    {
        return $this->hasMany(
            Peminjamandetail::class,
            'no_transaksi',
            'no_transaksi'
        );
    }

    public function user_return()
    {
        return $this->hasOne(User::class, 'id', 'operator_return');
    }

    public function user_cancel()
    {
        return $this->hasOne(User::class, 'id', 'operator_cancel');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'operator_id');
    }
}
