<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';
    protected $fillable = [
        'varian_id','customer_id','jumlah_varian','total_harga','status_bayar','alamat_kirim','status_kirim','konfirm_kirim'
    ];

    public function varian()
    {
        return $this->belongsTo(VarianProduk::class, 'varian_id');
    }
}
