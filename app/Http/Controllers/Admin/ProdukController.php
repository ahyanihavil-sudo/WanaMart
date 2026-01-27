<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\VarianProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Produk::with(['kategori','varians'])->latest();

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function($w) use ($q) {
                $w->where('nama', 'like', "%$q%")
                  ->orWhere('pabrikan', 'like', "%$q%");
            });
        }

        $produks = $query->paginate(10)->appends($request->only('kategori_id','q'));
        $kategoris = Kategori::orderBy('nama')->get();

        return view('admin.produk.index', compact('produks','kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('admin.produk.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required','string','max:255'],
            'kategori_id' => ['required','exists:kategoris,id'],
            'deskripsi' => ['nullable','string'],
            'pabrikan' => ['nullable','string','max:255'],
            'variants' => ['required','array','min:1'],
            'variants.*.ukuran' => ['nullable','string','max:100'],
            'variants.*.satuan' => ['nullable','string','max:50'],
            'variants.*.harga_beli' => ['required','numeric','min:0'],
            'variants.*.harga_jual_ecer' => ['required','numeric','min:0'],
            'variants.*.harga_jual_grosir' => ['required','numeric','min:0'],
            'variants.*.gambar.*' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $produk = Produk::create([
                'nama' => $validated['nama'],
                'kategori_id' => $validated['kategori_id'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'pabrikan' => $validated['pabrikan'] ?? null,
            ]);

            foreach ($validated['variants'] as $idx => $row) {
                $paths = [];
                if ($request->hasFile("variants.$idx.gambar")) {
                    foreach ($request->file("variants.$idx.gambar") as $image) {
                        $paths[] = $image->store('produk', 'public');
                    }
                }
                VarianProduk::create([
                    'produk_id' => $produk->id,
                    'gambar' => $paths,
                    'ukuran' => $row['ukuran'] ?? null,
                    'satuan' => $row['satuan'] ?? null,
                    'harga_beli' => $row['harga_beli'],
                    'harga_jual_ecer' => $row['harga_jual_ecer'],
                    'harga_jual_grosir' => $row['harga_jual_grosir'],
                ]);
            }
        });

        return redirect()->route('admin.produk.index')->with('status','Produk berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        return redirect()->route('admin.produk.edit', $produk);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        $kategoris = Kategori::orderBy('nama')->get();
        $produk->load('varians');
        return view('admin.produk.edit', compact('produk','kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'nama' => ['required','string','max:255'],
            'kategori_id' => ['required','exists:kategoris,id'],
            'deskripsi' => ['nullable','string'],
            'pabrikan' => ['nullable','string','max:255'],
            'variants' => ['required','array','min:1'],
            'variants.*.ukuran' => ['nullable','string','max:100'],
            'variants.*.satuan' => ['nullable','string','max:50'],
            'variants.*.harga_beli' => ['required','numeric','min:0'],
            'variants.*.harga_jual_ecer' => ['required','numeric','min:0'],
            'variants.*.harga_jual_grosir' => ['required','numeric','min:0'],
            'variants.*.gambar.*' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        DB::transaction(function () use ($request, $validated, $produk) {
            $produk->update([
                'nama' => $validated['nama'],
                'kategori_id' => $validated['kategori_id'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'pabrikan' => $validated['pabrikan'] ?? null,
            ]);

            // Simple approach: replace existing variants with submitted ones
            // Delete old variant images
            foreach ($produk->varians as $old) {
                if (is_array($old->gambar)) {
                    foreach ($old->gambar as $path) {
                        if ($path && Storage::disk('public')->exists($path)) {
                            Storage::disk('public')->delete($path);
                        }
                    }
                }
            }
            $produk->varians()->delete();

            foreach ($validated['variants'] as $idx => $row) {
                $paths = [];
                if ($request->hasFile("variants.$idx.gambar")) {
                    foreach ($request->file("variants.$idx.gambar") as $image) {
                        $paths[] = $image->store('produk', 'public');
                    }
                }
                VarianProduk::create([
                    'produk_id' => $produk->id,
                    'gambar' => $paths,
                    'ukuran' => $row['ukuran'] ?? null,
                    'satuan' => $row['satuan'] ?? null,
                    'harga_beli' => $row['harga_beli'],
                    'harga_jual_ecer' => $row['harga_jual_ecer'],
                    'harga_jual_grosir' => $row['harga_jual_grosir'],
                ]);
            }
        });

        return redirect()->route('admin.produk.index')->with('status','Produk berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        if (is_array($produk->gambar)) {
            foreach ($produk->gambar as $path) {
                if ($path && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        }
        $produk->delete();
        return redirect()->route('admin.produk.index')->with('status','Produk berhasil dihapus');
    }
}
