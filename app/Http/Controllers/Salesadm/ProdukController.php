<?php

namespace App\Http\Controllers\Salesadm;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::with('kategori')->latest()->paginate(15);
        return view('salesadm.produk.index', compact('produks'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('salesadm.produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required','string','max:255'],
            'kategori_id' => ['nullable','exists:kategoris,id'],
            'deskripsi' => ['nullable','string'],
            'pabrikan' => ['nullable','string','max:255'],
            'ukuran' => ['nullable','string','max:255'],
            'satuan' => ['nullable','string','max:100'],
            'harga_beli' => ['nullable','numeric','min:0'],
            'harga_jual_ecer' => ['nullable','numeric','min:0'],
            'harga_jual_grosir' => ['nullable','numeric','min:0'],
        ]);

        Produk::create($data);

        return redirect()->route('salesadm.produk.index')->with('status','Produk berhasil dibuat');
    }

    public function edit(Produk $produk)
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('salesadm.produk.edit', compact('produk','kategoris'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'nama' => ['required','string','max:255'],
            'kategori_id' => ['nullable','exists:kategoris,id'],
            'deskripsi' => ['nullable','string'],
            'pabrikan' => ['nullable','string','max:255'],
            'ukuran' => ['nullable','string','max:255'],
            'satuan' => ['nullable','string','max:100'],
            'harga_beli' => ['nullable','numeric','min:0'],
            'harga_jual_ecer' => ['nullable','numeric','min:0'],
            'harga_jual_grosir' => ['nullable','numeric','min:0'],
        ]);

        $produk->update($data);

        return redirect()->route('salesadm.produk.index')->with('status','Produk berhasil diupdate');
    }
}
