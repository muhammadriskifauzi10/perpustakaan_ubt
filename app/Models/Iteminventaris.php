<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iteminventaris extends Model
{
    use HasFactory;

    protected $table = 'item_inventaris';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'buku_id',
        'item_code',
        'received_date',
        'order_date',
        'destroy_date',
        'operator_destroy',
        'status',
        'operator_id',
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id', 'id');
    }
}
