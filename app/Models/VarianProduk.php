<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VarianProduk extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'produk_id',
        'barcode',
        'gambar',
        'ukuran',
        'satuan',
        'harga_beli',
        'harga_jual_ecer',
        'harga_jual_grosir',
    ];

    protected $casts = [
        'gambar' => 'array',
        'harga_beli' => 'decimal:2',
        'harga_jual_ecer' => 'decimal:2',
        'harga_jual_grosir' => 'decimal:2',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function persediaan()
    {
        return $this->hasOne(Persediaan::class, 'varian_id');
    }
}
