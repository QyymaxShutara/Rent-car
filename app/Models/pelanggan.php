<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';

    public $timestamps = false; // We can set this to false to avoid issues with standard timestamps

    protected $fillable = [
        'nama',
        'email',
        'password',
        'KTP',
        'alamat',
        'nomor telepon',
        'time',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->time)) {
                $model->time = now();
            }
        });
    }
}

