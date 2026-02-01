<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Persediaan;
use App\Models\VarianProduk;
use Illuminate\Http\Request;

class PersediaanController extends Controller
{
    public function index()
    {
        $persediaans = Persediaan::with(['varian.produk'])->latest('id')->paginate(15);
        return view('kasir.persediaan.index', compact('persediaans'));
    }

    public function create()
    {
        $varians = VarianProduk::with('produk')->get();
        return view('kasir.persediaan.create', compact('varians'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'varian_id' => ['required','exists:varian_produks,id'],
            'jumlah_persediaan' => ['required','integer','min:1'],
        ]);

        $pers = Persediaan::firstOrCreate(['varian_id' => $data['varian_id']], ['jumlah_persediaan' => 0]);
        $pers->increment('jumlah_persediaan', (int) $data['jumlah_persediaan']);

        return redirect()->route('kasir.persediaan.index')->with('status', 'Persediaan berhasil ditambahkan');
    }
}
