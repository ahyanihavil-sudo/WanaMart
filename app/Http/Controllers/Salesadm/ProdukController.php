<?php

namespace App\Http\Controllers\Salesadm;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        if ($status !== null && !in_array($status, ['pending', 'acc', 'reject'], true)) {
            $status = null;
        }

        $query = Produk::with('kategori')->latest();
        if ($status) {
            $query->where('status', $status);
        }

        $produks = $query->paginate(15)->appends($request->only('status'));

        $statusCounts = Produk::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalCount = Produk::count();

        return view('salesadm.produk.index', compact('produks', 'status', 'statusCounts', 'totalCount'));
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
            'mitra' => ['nullable','string','max:255'],
            'jumlah_produk' => ['nullable','integer','min:0'],
            'harga_beli' => ['nullable','numeric','min:0'],
            'harga_jual_ecer' => ['nullable','numeric','min:0'],
            'harga_jual_grosir' => ['nullable','numeric','min:0'],
            'foto_produk' => ['nullable','image','mimes:jpeg,png,jpg,gif','max:2048'],
            'metode_promosi' => ['nullable','array'],
            'metode_promosi.*' => ['string','distinct'],
        ]);

        // Handle metode promosi array
        if (isset($data['metode_promosi'])) {
            $data['metode_promosi'] = implode(', ', $data['metode_promosi']);
        }

        // Handle file upload
        if ($request->hasFile('foto_produk')) {
            $image = $request->file('foto_produk');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/produk'), $imageName);
            $data['gambar'] = 'produk/' . $imageName;
        }

        // Produk yang dibuat SalesAdm harus diajukan dulu ke admin
        $data['status'] = 'pending';
        $data['catatan_admin'] = null;

        Produk::create($data);

        return redirect()->route('salesadm.produk.index')->with('status','Produk berhasil diajukan ke admin');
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

    public function updateStatus(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'status' => ['required', 'in:acc,reject'],
            'catatan_admin' => ['nullable', 'string', 'max:500']
        ]);

        $produk->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Status produk berhasil diperbarui'
        ]);
    }
}
