<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanMetodePembayaranController extends Controller
{
    public function index(Request $request)
    {
        // Default to today if no date specified
        $tanggal = $request->filled('tanggal') ? 
            Carbon::parse($request->tanggal) : 
            Carbon::today();
        
        // Get payment method statistics for the specified date
        $paymentStats = $this->getPaymentMethodStats($tanggal);
        
        // Get comparison with previous day for trend analysis
        $previousDayStats = $this->getPaymentMethodStats($tanggal->copy()->subDay());
        
        // Calculate trends
        $trends = $this->calculateTrends($paymentStats, $previousDayStats);
        
        // Get daily summary
        $dailySummary = $this->getDailySummary($tanggal);
        
        return view('kasir.laporan-metode-pembayaran.index', compact(
            'paymentStats', 
            'trends', 
            'dailySummary', 
            'tanggal'
        ));
    }
    
    /**
     * Get payment method statistics for a specific date
     */
    private function getPaymentMethodStats($date)
    {
        $stats = Transaksi::whereDate('created_at', $date)
            ->where('status_bayar', 'terbayar')
            ->whereNotNull('metode_bayar')
            ->groupBy('metode_bayar')
            ->selectRaw('
                metode_bayar,
                COUNT(*) as jumlah_transaksi,
                SUM(total_harga) as total_nominal
            ')
            ->orderBy('total_nominal', 'desc')
            ->get();
        
        // Initialize with all payment methods
        $paymentMethods = ['tunai', 'qris', 'transfer'];
        $result = [];
        
        foreach ($paymentMethods as $method) {
            $stat = $stats->where('metode_bayar', $method)->first();
            $result[$method] = [
                'metode' => $method,
                'jumlah_transaksi' => $stat->jumlah_transaksi ?? 0,
                'total_nominal' => $stat->total_nominal ?? 0,
                'display_name' => $this->getDisplayName($method),
                'icon' => $this->getIcon($method),
                'color' => $this->getColor($method)
            ];
        }
        
        return collect($result);
    }
    
    /**
     * Calculate trends compared to previous day
     */
    private function calculateTrends($currentStats, $previousStats)
    {
        $trends = [];
        
        foreach ($currentStats as $method => $current) {
            $previous = $previousStats[$method] ?? ['jumlah_transaksi' => 0, 'total_nominal' => 0];
            
            $transaksiTrend = $this->calculateTrendPercentage(
                $current['jumlah_transaksi'], 
                $previous['jumlah_transaksi']
            );
            
            $nominalTrend = $this->calculateTrendPercentage(
                $current['total_nominal'], 
                $previous['total_nominal']
            );
            
            $trends[$method] = [
                'transaksi_trend' => $transaksiTrend,
                'nominal_trend' => $nominalTrend,
                'transaksi_icon' => $this->getTrendIcon($transaksiTrend),
                'nominal_icon' => $this->getTrendIcon($nominalTrend)
            ];
        }
        
        return $trends;
    }
    
    /**
     * Get daily summary statistics
     */
    private function getDailySummary($date)
    {
        $summary = Transaksi::whereDate('created_at', $date)
            ->where('status_bayar', 'terbayar')
            ->selectRaw('
                COUNT(*) as total_transaksi,
                SUM(total_harga) as total_nominal,
                AVG(total_harga) as rata_rata_transaksi
            ')
            ->first();
        
        return [
            'total_transaksi' => $summary->total_transaksi ?? 0,
            'total_nominal' => $summary->total_nominal ?? 0,
            'rata_rata_transaksi' => $summary->rata_rata_transaksi ?? 0,
            'tanggal' => $date->format('d F Y')
        ];
    }
    
    /**
     * Calculate trend percentage
     */
    private function calculateTrendPercentage($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        
        return round((($current - $previous) / $previous) * 100, 1);
    }
    
    /**
     * Get display name for payment method
     */
    private function getDisplayName($method)
    {
        $names = [
            'tunai' => 'Tunai',
            'qris' => 'QRIS',
            'transfer' => 'Transfer Bank'
        ];
        
        return $names[$method] ?? ucfirst($method);
    }
    
    /**
     * Get icon for payment method
     */
    private function getIcon($method)
    {
        $icons = [
            'tunai' => 'fas fa-money-bill-wave',
            'qris' => 'fas fa-qrcode',
            'transfer' => 'fas fa-exchange-alt'
        ];
        
        return $icons[$method] ?? 'fas fa-credit-card';
    }
    
    /**
     * Get color for payment method
     */
    private function getColor($method)
    {
        $colors = [
            'tunai' => 'success',
            'qris' => 'primary',
            'transfer' => 'info'
        ];
        
        return $colors[$method] ?? 'secondary';
    }
    
    /**
     * Get trend icon based on percentage
     */
    private function getTrendIcon($percentage)
    {
        if ($percentage > 0) {
            return 'fas fa-arrow-up text-success';
        } elseif ($percentage < 0) {
            return 'fas fa-arrow-down text-danger';
        } else {
            return 'fas fa-minus text-muted';
        }
    }
    
    /**
     * Export report to PDF (placeholder for future implementation)
     */
    public function exportPdf(Request $request)
    {
        $tanggal = $request->filled('tanggal') ? 
            Carbon::parse($request->tanggal) : 
            Carbon::today();
        
        $paymentStats = $this->getPaymentMethodStats($tanggal);
        $dailySummary = $this->getDailySummary($tanggal);
        
        return view('kasir.laporan-metode-pembayaran.export', compact(
            'paymentStats', 
            'dailySummary', 
            'tanggal'
        ));
    }
    
    /**
     * Print report (optimized for printing)
     */
    public function print(Request $request)
    {
        $tanggal = $request->filled('tanggal') ? 
            Carbon::parse($request->tanggal) : 
            Carbon::today();
        
        $paymentStats = $this->getPaymentMethodStats($tanggal);
        $dailySummary = $this->getDailySummary($tanggal);
        
        return view('kasir.laporan-metode-pembayaran.print', compact(
            'paymentStats', 
            'dailySummary', 
            'tanggal'
        ));
    }
    
    /**
     * Get API data for charts (AJAX endpoint)
     */
    public function getChartData(Request $request)
    {
        $tanggal = $request->filled('tanggal') ? 
            Carbon::parse($request->tanggal) : 
            Carbon::today();
        
        $paymentStats = $this->getPaymentMethodStats($tanggal);
        
        // Format for chart library
        $chartData = [
            'labels' => $paymentStats->pluck('display_name'),
            'data' => $paymentStats->pluck('total_nominal'),
            'transactions' => $paymentStats->pluck('jumlah_transaksi'),
            'colors' => ['#28a745', '#007bff', '#17a2b8']
        ];
        
        return response()->json($chartData);
    }
    
    /**
     * Get weekly comparison data
     */
    public function getWeeklyComparison(Request $request)
    {
        $endDate = $request->filled('tanggal') ? 
            Carbon::parse($request->tanggal) : 
            Carbon::today();
        
        $startDate = $endDate->copy()->subDays(6);
        
        $weeklyData = [];
        
        for ($date = $startDate; $date <= $endDate; $date->addDay()) {
            $dailyStats = $this->getPaymentMethodStats($date);
            $weeklyData[] = [
                'tanggal' => $date->format('Y-m-d'),
                'hari' => $date->format('D'),
                'tunai' => $dailyStats['tunai']['total_nominal'] ?? 0,
                'qris' => $dailyStats['qris']['total_nominal'] ?? 0,
                'transfer' => $dailyStats['transfer']['total_nominal'] ?? 0,
                'total' => $dailyStats->sum('total_nominal')
            ];
        }
        
        return response()->json($weeklyData);
    }
}
