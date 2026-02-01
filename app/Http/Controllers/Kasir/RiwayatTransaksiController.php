<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\VarianProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RiwayatTransaksiController extends Controller
{
    public function index(Request $request)
    {
        // Query transaksi dengan relasi
        $query = Transaksi::with(['varian.produk', 'user'])
            ->where('status_bayar', 'terbayar')
            ->latest('created_at');
        
        // Filter tanggal
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $tanggalAwal = $request->tanggal_awal . ' 00:00:00';
            $tanggalAkhir = $request->tanggal_akhir . ' 23:59:59';
            $query->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir]);
        } elseif ($request->filled('tanggal_awal')) {
            $tanggalAwal = $request->tanggal_awal . ' 00:00:00';
            $query->where('created_at', '>=', $tanggalAwal);
        } elseif ($request->filled('tanggal_akhir')) {
            $tanggalAkhir = $request->tanggal_akhir . ' 23:59:59';
            $query->where('created_at', '<=', $tanggalAkhir);
        } else {
            // Default: hari ini
            $query->whereDate('created_at', today());
        }
        
        // Search nomor transaksi
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('id', 'like', "%{$searchTerm}%")
                  ->orWhereHas('user', function($subQ) use ($searchTerm) {
                      $subQ->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }
        
        // Filter metode pembayaran
        if ($request->filled('metode_bayar')) {
            $query->where('metode_bayar', $request->metode_bayar);
        }
        
        // Get transactions dengan pagination
        $transaksis = $query->paginate(20);
        
        // Generate nomor transaksi unik untuk setiap record
        $transaksis->getCollection()->transform(function ($transaksi) {
            $transaksi->nomor_transaksi = 'TRX' . str_pad($transaksi->id, 6, '0', STR_PAD_LEFT);
            return $transaksi;
        });
        
        // Statistik
        $stats = [
            'total_transaksi' => $query->count(),
            'total_pendapatan' => $query->sum('total_harga'),
            'transaksi_hari_ini' => Transaksi::whereDate('created_at', today())->count(),
        ];
        
        return view('kasir.riwayat-transaksi.index', compact('transaksis', 'stats'));
    }
    
    public function show(Transaksi $riwayat_transaksi)
    {
        // Load relasi yang diperlukan
        $riwayat_transaksi->load(['varian.produk', 'user']);
        
        // Generate nomor transaksi
        $riwayat_transaksi->nomor_transaksi = 'TRX' . str_pad($riwayat_transaksi->id, 6, '0', STR_PAD_LEFT);
        
        // Ambil semua transaksi dengan nomor yang sama (jika ada multiple items)
        $relatedTransactions = Transaksi::with(['varian.produk'])
            ->where('user_id', $riwayat_transaksi->user_id)
            ->where('created_at', '>=', $riwayat_transaksi->created_at->subMinutes(5))
            ->where('created_at', '<=', $riwayat_transaksi->created_at->addMinutes(5))
            ->where('status_bayar', 'terbayar')
            ->get();
        
        return view('kasir.riwayat-transaksi.show', compact('riwayat_transaksi', 'relatedTransactions'));
    }
    
    public function printStruk(Transaksi $riwayat_transaksi)
    {
        // Load relasi yang diperlukan
        $riwayat_transaksi->load(['varian.produk', 'user']);
        
        // Generate nomor transaksi
        $riwayat_transaksi->nomor_transaksi = 'TRX' . str_pad($riwayat_transaksi->id, 6, '0', STR_PAD_LEFT);
        
        // Ambil semua transaksi terkait (multiple items dalam 1 sesi)
        $relatedTransactions = Transaksi::with(['varian.produk'])
            ->where('user_id', $riwayat_transaksi->user_id)
            ->where('created_at', '>=', $riwayat_transaksi->created_at->subMinutes(5))
            ->where('created_at', '<=', $riwayat_transaksi->created_at->addMinutes(5))
            ->where('status_bayar', 'terbayar')
            ->orderBy('created_at')
            ->get();
        
        // Calculate total
        $totalBelanja = $relatedTransactions->sum('total_harga');
        
        return view('kasir.riwayat-transaksi.struk', compact('riwayat_transaksi', 'relatedTransactions', 'totalBelanja'));
    }
    
    public function exportPdf(Request $request)
    {
        // Similar to index but for PDF export
        $query = Transaksi::with(['varian.produk', 'user'])
            ->where('status_bayar', 'terbayar')
            ->latest('created_at');
        
        // Apply same filters as index
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $tanggalAwal = $request->tanggal_awal . ' 00:00:00';
            $tanggalAkhir = $request->tanggal_akhir . ' 23:59:59';
            $query->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir]);
        }
        
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('id', 'like', "%{$searchTerm}%")
                  ->orWhereHas('user', function($subQ) use ($searchTerm) {
                      $subQ->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }
        
        $transaksis = $query->get();
        
        // Generate nomor transaksi
        $transaksis->transform(function ($transaksi) {
            $transaksi->nomor_transaksi = 'TRX' . str_pad($transaksi->id, 6, '0', STR_PAD_LEFT);
            return $transaksi;
        });
        
        return view('kasir.riwayat-transaksi.export', compact('transaksis'));
    }
    
    /**
     * Get transaction statistics for dashboard
     */
    public function getStats()
    {
        $today = now()->format('Y-m-d');
        $thisMonth = now()->format('Y-m');
        
        $stats = [
            'hari_ini' => [
                'jumlah' => Transaksi::whereDate('created_at', $today)->count(),
                'total' => Transaksi::whereDate('created_at', $today)->sum('total_harga'),
            ],
            'bulan_ini' => [
                'jumlah' => Transaksi::whereMonth('created_at', now()->month)->count(),
                'total' => Transaksi::whereMonth('created_at', now()->month)->sum('total_harga'),
            ],
            'semua' => [
                'jumlah' => Transaksi::count(),
                'total' => Transaksi::sum('total_harga'),
            ],
        ];
        
        return response()->json($stats);
    }
}
