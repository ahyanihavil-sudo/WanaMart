<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\VarianProduk;
use App\Models\Persediaan;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $cart = Session::get('kasir_transaksi_cart', []);
        $total = $this->calculateTotal($cart);
        
        // Get products with search and filter
        $query = Produk::with(['kategori', 'varians'])
            ->whereHas('varians', function($q) {
                $q->where('harga_jual_ecer', '>', 0);
            });
            
        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('nama', 'like', "%{$searchTerm}%")
                  ->orWhere('ukuran', 'like', "%{$searchTerm}%")
                  ->orWhere('satuan', 'like', "%{$searchTerm}%");
            });
        }
        
        // Category filter
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }
        
        $produks = $query->orderBy('nama')->get();
        $kategoris = Kategori::orderBy('nama')->get();
        
        return view('kasir.transaksi.index', compact('cart', 'total', 'produks', 'kategoris'));
    }
    
    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'varian_id' => 'required|exists:varian_produks,id',
            'quantity' => 'required|integer|min:1|max:100',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Input tidak valid',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $cart = Session::get('kasir_transaksi_cart', []);
        $varianId = $request->varian_id;
        $quantity = (int) $request->quantity;
        
        // Get product and check stock
        $varian = VarianProduk::with('produk')->findOrFail($varianId);
        $persediaan = Persediaan::where('varian_id', $varianId)->first();
        
        if (!$persediaan || $persediaan->jumlah_persediaan < $quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi. Tersedia: ' . ($persediaan->jumlah_persediaan ?? 0)
            ], 422);
        }
        
        // Add or update cart
        if (isset($cart[$varianId])) {
            $newQuantity = $cart[$varianId]['quantity'] + $quantity;
            if ($persediaan->jumlah_persediaan < $newQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi. Tersedia: ' . $persediaan->jumlah_persediaan
                ], 422);
            }
            $cart[$varianId]['quantity'] = $newQuantity;
        } else {
            $cart[$varianId] = [
                'varian_id' => $varian->id,
                'nama_produk' => $varian->produk->nama,
                'ukuran' => $varian->ukuran,
                'satuan' => $varian->satuan,
                'harga' => (float) ($varian->harga_jual_ecer ?? 0),
                'quantity' => $quantity,
                'available_stock' => $persediaan->jumlah_persediaan
            ];
        }
        
        Session::put('kasir_transaksi_cart', $cart);
        
        return response()->json([
            'success' => true,
            'message' => 'Produk ditambahkan ke keranjang',
            'cart_count' => count($cart),
            'cart_total' => $this->calculateTotal($cart)
        ]);
    }
    
    public function updateCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'varian_id' => 'required|exists:varian_produks,id',
            'quantity' => 'required|integer|min:0|max:100',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Input tidak valid'
            ], 422);
        }
        
        $cart = Session::get('kasir_transaksi_cart', []);
        $varianId = $request->varian_id;
        $quantity = (int) $request->quantity;
        
        if ($quantity == 0) {
            unset($cart[$varianId]);
        } else {
            // Check stock
            $persediaan = Persediaan::where('varian_id', $varianId)->first();
            if (!$persediaan || $persediaan->jumlah_persediaan < $quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi. Tersedia: ' . ($persediaan->jumlah_persediaan ?? 0)
                ], 422);
            }
            
            $cart[$varianId]['quantity'] = $quantity;
        }
        
        Session::put('kasir_transaksi_cart', $cart);
        
        return response()->json([
            'success' => true,
            'message' => 'Keranjang diperbarui',
            'cart_count' => count($cart),
            'cart_total' => $this->calculateTotal($cart),
            'cart_items' => $cart
        ]);
    }
    
    public function removeFromCart(Request $request, $varianId)
    {
        $cart = Session::get('kasir_transaksi_cart', []);
        unset($cart[$varianId]);
        Session::put('kasir_transaksi_cart', $cart);
        
        return response()->json([
            'success' => true,
            'message' => 'Item dihapus dari keranjang',
            'cart_count' => count($cart),
            'cart_total' => $this->calculateTotal($cart)
        ]);
    }
    
    public function clearCart()
    {
        Session::forget('kasir_transaksi_cart');
        
        return response()->json([
            'success' => true,
            'message' => 'Keranjang dikosongkan'
        ]);
    }
    
    public function processPayment(Request $request)
    {
        $cart = Session::get('kasir_transaksi_cart', []);
        
        if (empty($cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang kosong'
            ], 422);
        }
        
        $validator = Validator::make($request->all(), [
            'payment_method' => 'required|in:tunai,qris,transfer',
            'amount_received' => 'required_if:payment_method,tunai|numeric|min:0',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Input pembayaran tidak valid',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $total = $this->calculateTotal($cart);
        $paymentMethod = $request->payment_method;
        $amountReceived = $paymentMethod === 'tunai' ? (float) $request->amount_received : $total;
        
        if ($paymentMethod === 'tunai' && $amountReceived < $total) {
            return response()->json([
                'success' => false,
                'message' => 'Uang diterima kurang dari total belanja'
            ], 422);
        }
        
        // Process transaction
        DB::transaction(function () use ($cart, $total, $paymentMethod, $amountReceived) {
            foreach ($cart as $item) {
                $varianId = $item['varian_id'];
                $quantity = $item['quantity'];
                $harga = $item['harga'];
                $itemTotal = $harga * $quantity;
                
                // Update stock
                $persediaan = Persediaan::where('varian_id', $varianId)->first();
                if ($persediaan && $persediaan->jumlah_persediaan >= $quantity) {
                    $persediaan->decrement('jumlah_persediaan', $quantity);
                }
                
                // Create transaction record
                Transaksi::create([
                    'varian_id' => $varianId,
                    'customer_id' => null,
                    'jumlah_varian' => $quantity,
                    'total_harga' => $itemTotal,
                    'status_bayar' => 'terbayar',
                    'metode_bayar' => $paymentMethod,
                    'alamat_kirim' => null,
                    'status_kirim' => 'completed',
                    'konfirm_kirim' => true,
                    'user_id' => auth()->id(),
                ]);
            }
        });
        
        $change = $paymentMethod === 'tunai' ? $amountReceived - $total : 0;
        
        // Clear cart
        Session::forget('kasir_transaksi_cart');
        
        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil diproses',
            'transaction_data' => [
                'total' => $total,
                'payment_method' => $paymentMethod,
                'amount_received' => $amountReceived,
                'change' => $change,
                'items' => array_values($cart),
                'transaction_time' => now()->format('d/m/Y H:i:s')
            ]
        ]);
    }
    
    private function calculateTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['quantity'];
        }
        return $total;
    }
    
    public function searchProduct(Request $request)
    {
        $search = $request->get('q');
        $produks = Produk::with(['kategori', 'varians'])
            ->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('ukuran', 'like', "%{$search}%")
                  ->orWhere('satuan', 'like', "%{$search}%");
            })
            ->whereHas('varians', function($q) {
                $q->where('harga_jual_ecer', '>', 0);
            })
            ->limit(10)
            ->get();
            
        return response()->json([
            'products' => $produks->map(function($produk) {
                return [
                    'id' => $produk->id,
                    'nama' => $produk->nama,
                    'kategori' => $produk->kategori->nama ?? 'Tidak ada kategori',
                    'varians' => $produk->varians->map(function($varian) {
                        return [
                            'id' => $varian->id,
                            'ukuran' => $varian->ukuran,
                            'satuan' => $varian->satuan,
                            'harga' => $varian->harga_jual_ecer,
                            'display_name' => $varian->ukuran ? "{$varian->ukuran} {$varian->satuan}" : $varian->satuan
                        ];
                    })
                ];
            })
        ]);
    }
}
