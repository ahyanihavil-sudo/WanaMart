<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;
use App\Models\VarianProduk;

class Produk extends Model
{
    protected $connection = 'mysql';
    protected $fillable = [
        'nama',
        'kategori_id',
        'deskripsi',
        'metode_promosi',
        'mitra',
        'jumlah_produk',
        'gambar',
        'harga_beli',
        'harga_jual_ecer',
        'harga_jual_grosir',
        'status',
        'catatan_admin',
    ];

    protected $casts = [
        'gambar' => 'array',
        'harga_beli' => 'decimal:2',
        'harga_jual_ecer' => 'decimal:2',
        'harga_jual_grosir' => 'decimal:2',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function varians()
    {
        return $this->hasMany(VarianProduk::class, 'produk_id');
    }

    public function getDisplayImageAttribute()
    {
        // Always use first varian image if available
        $varian = $this->relationLoaded('varians') ? $this->varians->first() : $this->varians()->first();
        if ($varian) {
            $vg = $varian->gambar;
            if (is_array($vg) && count($vg) > 0) {
                return $vg[0];
            }
            if (is_string($vg) && !empty($vg)) {
                return $vg;
            }
        }
        return null;
    }
}
