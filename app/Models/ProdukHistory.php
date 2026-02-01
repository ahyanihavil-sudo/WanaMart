<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produk;
use App\Models\User;

class ProdukHistory extends Model
{
    protected $fillable = [
        'produk_id',
        'user_id',
        'role',
        'action',
        'before',
        'after',
        'note',
    ];

    protected $casts = [
        'before' => 'array',
        'after' => 'array',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
