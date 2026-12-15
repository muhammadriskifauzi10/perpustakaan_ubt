<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $primaryKey = 'id';

    protected $fillable = [
        'isbn_issn',
        'kode_buku',
        'title',
        'jenis_buku',
        'kategoribuku_id',
        'jumlah_buku_real',
        'jumlah_buku',
        'buku_dipinjam',
        'author_id',
        'publisher_id',
        'publish_year',
        'language_id',
        'notes',
        'image',
        'status',
        'operator_id',
    ];

    public function kategoribuku()
    {
        return $this->hasOne(Kategoribuku::class, 'id', 'kategoribuku_id');
    }
    public function penulisbuku()
    {
        return $this->hasOne(Penulis::class, 'id', 'author_id');
    }
    public function penerbitbuku()
    {
        return $this->hasOne(Penerbit::class, 'id', 'publisher_id');
    }
}
