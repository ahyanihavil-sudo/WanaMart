<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\VarianProduk;
use App\Models\Persediaan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokMenipisController extends Controller
{
    public function index(Request $request)
    {
        // Query produk dengan varian dan persediaan
        $query = Produk::with(['kategori', 'varians' => function($q) {
                $q->with('persediaan');
            }])
            ->whereHas('varians');
        
        // Filter berdasarkan status stok
        if ($request->filled('status_filter')) {
            $statusFilter = $request->status_filter;
            $query->whereHas('varians.persediaan', function($q) use ($statusFilter) {
                if ($statusFilter === 'aman') {
                    $q->where('jumlah_persediaan', '>', 10);
                } elseif ($statusFilter === 'menipis') {
                    $q->where('jumlah_persediaan', '>', 0)->where('jumlah_persediaan', '<=', 10);
                } elseif ($statusFilter === 'habis') {
                    $q->where('jumlah_persediaan', '=', 0);
                }
            });
        }
        
        // Search produk
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('nama', 'like', "%{$searchTerm}%")
                  ->orWhere('ukuran', 'like', "%{$searchTerm}%")
                  ->orWhere('satuan', 'like', "%{$searchTerm}%");
            });
        }
        
        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }
        
        $produks = $query->orderBy('nama')->paginate(20);
        
        // Process stok information untuk setiap produk
        $produkData = [];
        foreach ($produks as $produk) {
            $totalStok = 0;
            $varianInfo = [];
            
            foreach ($produk->varians as $varian) {
                $stok = $varian->persediaan->jumlah_persediaan ?? 0;
                $totalStok += $stok;
                
                $varianInfo[] = [
                    'ukuran' => $varian->ukuran,
                    'satuan' => $varian->satuan,
                    'stok' => $stok,
                    'status' => $this->getStokStatus($stok)
                ];
            }
            
            $produkData[] = [
                'produk' => $produk,
                'total_stok' => $totalStok,
                'status' => $this->getStokStatus($totalStok),
                'varians' => $varianInfo
            ];
        }
        
        // Get statistics
        $stats = $this->getStokStatistics();
        
        // Get kategoris for filter
        $kategoris = Kategori::orderBy('nama')->get();
        
        return view('kasir.stok-menipis.index', compact('produkData', 'produks', 'stats', 'kategoris'));
    }
    
    /**
     * Get stock status based on quantity
     */
    private function getStokStatus($stok)
    {
        if ($stok == 0) {
            return [
                'label' => 'Habis',
                'color' => 'danger',
                'icon' => 'fas fa-times-circle',
                'badge_class' => 'badge-danger'
            ];
        } elseif ($stok <= 10) {
            return [
                'label' => 'Menipis',
                'color' => 'warning',
                'icon' => 'fas fa-exclamation-triangle',
                'badge_class' => 'badge-warning'
            ];
        } else {
            return [
                'label' => 'Aman',
                'color' => 'success',
                'icon' => 'fas fa-check-circle',
                'badge_class' => 'badge-success'
            ];
        }
    }
    
    /**
     * Get stock statistics
     */
    private function getStokStatistics()
    {
        $totalProduk = Produk::whereHas('varians')->count();
        
        // Get all stock data
        $stokData = DB::table('produks as p')
            ->join('varian_produks as vp', 'p.id', '=', 'vp.produk_id')
            ->leftJoin('persediaan as per', 'vp.id', '=', 'per.varian_id')
            ->select(
                DB::raw('SUM(COALESCE(per.jumlah_persediaan, 0)) as total_stok'),
                DB::raw('COUNT(DISTINCT p.id) as total_produk')
            )
            ->first();
        
        // Get status breakdown
        $statusBreakdown = DB::table('produks as p')
            ->join('varian_produks as vp', 'p.id', '=', 'vp.produk_id')
            ->leftJoin('persediaan as per', 'vp.id', '=', 'per.varian_id')
            ->select(
                'p.id',
                DB::raw('SUM(COALESCE(per.jumlah_persediaan, 0)) as total_stok_per_produk')
            )
            ->groupBy('p.id')
            ->get();
        
        $aman = 0;
        $menipis = 0;
        $habis = 0;
        
        foreach ($statusBreakdown as $item) {
            if ($item->total_stok_per_produk == 0) {
                $habis++;
            } elseif ($item->total_stok_per_produk <= 10) {
                $menipis++;
            } else {
                $aman++;
            }
        }
        
        return [
            'total_produk' => $totalProduk,
            'stok_aman' => $aman,
            'stok_menipis' => $menipis,
            'stok_habis' => $habis,
            'total_stok' => $stokData->total_stok ?? 0
        ];
    }
    
    /**
     * Get stock alerts for dashboard
     */
    public function getAlerts()
    {
        $criticalStocks = DB::table('produks as p')
            ->join('varian_produks as vp', 'p.id', '=', 'vp.produk_id')
            ->leftJoin('persediaan as per', 'vp.id', '=', 'per.varian_id')
            ->select(
                'p.nama',
                'p.id',
                DB::raw('SUM(COALESCE(per.jumlah_persediaan, 0)) as total_stok')
            )
            ->groupBy('p.id', 'p.nama')
            ->having('total_stok', '<=', 5)
            ->orderBy('total_stok', 'asc')
            ->limit(10)
            ->get();
        
        $alerts = [];
        foreach ($criticalStocks as $stock) {
            $alerts[] = [
                'produk' => $stock->nama,
                'stok' => $stock->total_stok,
                'status' => $stock->total_stok == 0 ? 'Habis' : 'Kritis',
                'urgency' => $stock->total_stok == 0 ? 'high' : 'medium'
            ];
        }
        
        return response()->json($alerts);
    }
    
    /**
     * Refresh stock data (AJAX endpoint)
     */
    public function refresh()
    {
        // Clear any cache if implemented
        $stats = $this->getStokStatistics();
        
        return response()->json([
            'success' => true,
            'message' => 'Data stok berhasil diperbarui',
            'stats' => $stats,
            'updated_at' => now()->format('d/m/Y H:i:s')
        ]);
    }
    
    /**
     * Get detailed stock information for a specific product
     */
    public function detail(Produk $produk)
    {
        $produk->load(['kategori', 'varians' => function($q) {
            $q->with('persediaan');
        }]);
        
        $varianData = [];
        foreach ($produk->varians as $varian) {
            $stok = $varian->persediaan->jumlah_persediaan ?? 0;
            $varianData[] = [
                'varian' => $varian,
                'stok' => $stok,
                'status' => $this->getStokStatus($stok)
            ];
        }
        
        return view('kasir.stok-menipis.detail', compact('produk', 'varianData'));
    }
}
