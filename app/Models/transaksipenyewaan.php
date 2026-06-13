<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transaksipenyewaan extends Model
{
    use HasFactory;

    protected $table = 'transaksi penyewaan';

    public $timestamps = false; // Migration doesn't have timestamps

    protected $fillable = [
        'penyewa',
        'tanggal sewa',
        'durasi sewa',
        'pembayaran',
    ];
}

