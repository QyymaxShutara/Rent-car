<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class inventarisbarang extends Model
{
    use HasFactory;

    protected $table = 'inventaris barang';

    public $timestamps = false; // The migration doesn't have timestamps()

    protected $fillable = [
        'jenis Iphone',
        'ketersediaan',
        'kondisi barang',
    ];
}

