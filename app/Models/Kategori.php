<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produk;

class Kategori extends Model
{
    protected $connection = 'mysql';
    protected $fillable = [
        'nama',
    ];

    public function produks()
    {
        return $this->hasMany(Produk::class, 'kategori_id');
    }
}
