<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produk;
use App\Models\User;
use App\Models\ProdukAdminFeedback;

class ProdukSalesRevision extends Model
{
    protected $fillable = [
        'produk_id',
        'sales_id',
        'admin_feedback_id',
        'catatan_revisi',
        'perubahan',
    ];

    protected $casts = [
        'perubahan' => 'array',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function sales()
    {
        return $this->belongsTo(User::class, 'sales_id');
    }

    public function adminFeedback()
    {
        return $this->belongsTo(ProdukAdminFeedback::class, 'admin_feedback_id');
    }
}
