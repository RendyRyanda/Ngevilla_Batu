<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Villa extends Model
{
    protected $fillable = [

        'nama_villa',
        'lokasi',
        'harga_per_malam',

        'jumlah_kamar',
        'jumlah_kamar_mandi',

        'kapasitas',
        'kapasitas_mobil',

        'wifi',
        'private_pool',

        'rating',

        'gambar_utama',
        'gambar_1',
        'gambar_2',
        'gambar_3',
        'gambar_4',
        'gambar_5',
        'gambar_6',

        'deskripsi',
        'status'
    ];
}