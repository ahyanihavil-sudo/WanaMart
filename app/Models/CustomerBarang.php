<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerBarang extends Model
{
    protected $table = 'customer_barang';
    
    protected $fillable = [
        'nama_barang',
        'foto_barang', 
        'jumlah_barang',
        'harga',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];
}
