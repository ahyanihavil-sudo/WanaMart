<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persediaan extends Model
{
    protected $table = 'persediaan';
    protected $fillable = ['varian_id','jumlah_persediaan'];

    public function varian()
    {
        return $this->belongsTo(VarianProduk::class, 'varian_id');
    }

    public function produk()
    {
        return $this->hasOneThrough(Produk::class, VarianProduk::class, 'id', 'produk_id', 'varian_id', 'id');
    }
}
