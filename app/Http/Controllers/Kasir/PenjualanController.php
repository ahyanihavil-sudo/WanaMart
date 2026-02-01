<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\VarianProduk;
use App\Models\Persediaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PenjualanController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::latest()->with(['varian.produk'])->paginate(15);
        $varians = VarianProduk::with('produk')->get();
        return view('kasir.penjualan.index', compact('transaksis','varians'));
    }

    public function create()
    {
        $varians = VarianProduk::with('produk')->get();
        return view('kasir.penjualan.create', compact('varians'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'varian_id' => ['required','exists:varian_produks,id'],
            'jumlah_varian' => ['required','integer','min:1'],
        ]);

        $transaksi = DB::transaction(function () use ($data) {
            $varian = VarianProduk::findOrFail($data['varian_id']);
            $harga_satuan = $varian->harga_jual_ecer ?? 0;
            $total = (float) $harga_satuan * (int) $data['jumlah_varian'];

            // Kurangi persediaan
            $pers = Persediaan::firstOrCreate(['varian_id' => $data['varian_id']], ['jumlah_persediaan' => 0]);
            if ($pers->jumlah_persediaan < $data['jumlah_varian']) {
                abort(422, 'Stok tidak mencukupi.');
            }
            $pers->decrement('jumlah_persediaan', $data['jumlah_varian']);

            // Catat transaksi sederhana
            return Transaksi::create([
                'varian_id' => $data['varian_id'],
                'customer_id' => null,
                'jumlah_varian' => $data['jumlah_varian'],
                'total_harga' => $total,
                'status_bayar' => 'terbayar',
                'alamat_kirim' => null,
                'status_kirim' => 'pending',
                'konfirm_kirim' => false,
            ]);
        });

        return redirect()->route('kasir.penjualan.show', $transaksi->id)
            ->with('status', 'Transaksi berhasil disimpan');
    }

    public function show(Transaksi $penjualan)
    {
        $penjualan->load('varian.produk');
        return view('kasir.penjualan.show', compact('penjualan'));
    }

    public function cart()
    {
        $cart = Session::get('kasir_cart', []);
        $varians = VarianProduk::with('produk')->get();
        return view('kasir.penjualan.cart', compact('cart','varians'));
    }

    public function checkout()
    {
        $cart = Session::get('kasir_cart', []);
        $total = 0.0;
        foreach ($cart as $row) {
            $harga = (float) ($row['harga'] ?? 0);
            $qty = (int) ($row['jumlah_varian'] ?? 0);
            $total += $harga * $qty;
        }
        return view('kasir.penjualan.checkout', [
            'cart' => $cart,
            'total' => $total,
        ]);
    }

    public function addItem(Request $request)
    {
        $data = $request->validate([
            'varian_id' => ['required','exists:varian_produks,id'],
            'jumlah_varian' => ['required','integer','min:1'],
        ]);

        $cart = Session::get('kasir_cart', []);
        $key = (string) $data['varian_id'];
        if (isset($cart[$key])) {
            $cart[$key]['jumlah_varian'] += (int) $data['jumlah_varian'];
        } else {
            $varian = VarianProduk::with('produk')->findOrFail($data['varian_id']);
            $cart[$key] = [
                'varian_id' => $varian->id,
                'nama_produk' => optional($varian->produk)->nama,
                'ukuran' => $varian->ukuran,
                'satuan' => $varian->satuan,
                'harga' => (float) ($varian->harga_jual_ecer ?? 0),
                'jumlah_varian' => (int) $data['jumlah_varian'],
            ];
        }
        Session::put('kasir_cart', $cart);
        return redirect()->route('kasir.penjualan.cart');
    }

    public function removeItem(Request $request, $varianId)
    {
        $cart = Session::get('kasir_cart', []);
        unset($cart[(string) $varianId]);
        Session::put('kasir_cart', $cart);
        return redirect()->route('kasir.penjualan.cart');
    }

    public function clearCart()
    {
        Session::forget('kasir_cart');
        return redirect()->route('kasir.penjualan.cart');
    }

    public function finalize(Request $request)
    {
        $cart = Session::get('kasir_cart', []);
        if (empty($cart)) {
            return redirect()->route('kasir.penjualan.cart')->with('status', 'Keranjang kosong');
        }

        // Hitung total
        $total = 0.0;
        foreach ($cart as $row) {
            $harga = (float) ($row['harga'] ?? 0);
            $qty = (int) ($row['jumlah_varian'] ?? 0);
            $total += $harga * $qty;
        }

        $validated = $request->validate([
            'amount_received' => ['required','numeric','min:0'],
        ]);

        $amountReceived = (float) $validated['amount_received'];
        if ($amountReceived < $total) {
            return back()->withErrors(['amount_received' => 'Uang diterima kurang dari total.'])->withInput();
        }

        DB::transaction(function () use ($cart) {
            foreach ($cart as $item) {
                $varianId = $item['varian_id'];
                $jumlah = (int) $item['jumlah_varian'];
                $varian = VarianProduk::findOrFail($varianId);
                $harga = (float) ($varian->harga_jual_ecer ?? 0);
                $total = $harga * $jumlah;

                $pers = Persediaan::firstOrCreate(['varian_id' => $varianId], ['jumlah_persediaan' => 0]);
                if ($pers->jumlah_persediaan < $jumlah) {
                    abort(422, 'Stok tidak mencukupi untuk salah satu item.');
                }
                $pers->decrement('jumlah_persediaan', $jumlah);

                Transaksi::create([
                    'varian_id' => $varianId,
                    'customer_id' => null,
                    'jumlah_varian' => $jumlah,
                    'total_harga' => $total,
                    'status_bayar' => 'terbayar',
                    'alamat_kirim' => null,
                    'status_kirim' => 'pending',
                    'konfirm_kirim' => false,
                ]);
            }
        });

        $change = $amountReceived - $total;
        $items = array_values($cart);
        Session::forget('kasir_cart');

        return view('kasir.penjualan.receipt', [
            'items' => $items,
            'total' => $total,
            'amount_received' => $amountReceived,
            'change' => $change,
            'printed_at' => now(),
        ]);
    }
}
