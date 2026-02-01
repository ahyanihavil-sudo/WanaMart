<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Produk;

class MarketController extends Controller
{
    public function index(Request $request)
    {
        $query = Program::whereNotNull('gambar_program');
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where('nama_program', 'like', "%$q%");
        }
        $programs = $query->orderByDesc('mulai_program')
            ->orderByDesc('id_program')
            ->limit(10)
            ->get();
        $kategoris = Kategori::orderBy('nama')->get();
        // Produk list with optional kategori filter
        $produkQuery = Produk::with(['kategori','varians'])->where('status', 'acc')->latest();
        if ($request->filled('kategori_id')) {
            $produkQuery->where('kategori_id', $request->kategori_id);
        }
        $produks = $produkQuery->limit(12)->get();
        $menus = Menu::with(['children' => function($q){ $q->where('is_active', true)->orderBy('order_no'); }])
            ->whereNull('parent_id')
            ->where('location','market')
            ->where('is_active', true)
            ->orderBy('order_no')
            ->get();
        return view('market.index', compact('programs','kategoris','menus','produks'));
    }

    public function showProduk(Produk $produk)
    {
        if ($produk->status !== 'acc') {
            $user = auth()->user();
            $allowed = $user && in_array($user->role, ['admin', 'salesadm'], true);
            if (!$allowed) {
                abort(404);
            }
        }
        $produk->load(['kategori','varians']);
        return view('market.produk.show', compact('produk'));
    }
}
