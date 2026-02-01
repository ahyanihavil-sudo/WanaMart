<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produk;
use App\Models\User;

class ProdukAdminFeedback extends Model
{
    protected $fillable = [
        'produk_id',
        'admin_id',
        'catatan_evaluasi',
        'checklist',
    ];

    protected $casts = [
        'checklist' => 'array',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
