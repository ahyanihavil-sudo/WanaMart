<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Persediaan total
        $persediaan = (int) (DB::table('persediaan')->sum('jumlah_persediaan') ?? 0);
        // Shipped or delivered quantities
        $shippedQty = (int) (DB::table('transaksis')
            ->whereIn('status_kirim', ['dikirim','diterima'])
            ->sum('jumlah_varian') ?? 0);
        $gudang = max(0, $persediaan - $shippedQty);
        $pengiriman = (int) (DB::table('transaksis')->where('status_kirim', 'dikirim')->count());

        // Transaksi totals
        $totalTransaksi = (int) DB::table('transaksis')->count();
        $terbayar = (int) DB::table('transaksis')->where('status_bayar', 'terbayar')->count();
        $belumTerbayar = (int) DB::table('transaksis')->where('status_bayar', 'belum_terbayar')->count();

        // Orders breakdown
        $orderCount = $totalTransaksi;
        $orderDikirim = (int) DB::table('transaksis')->where('status_kirim', 'dikirim')->count();
        $orderBelumTerbayar = $belumTerbayar;
        $orderSudahTerbayar = $terbayar;

        return view('admin.dashboard', compact(
            'persediaan','gudang','pengiriman',
            'totalTransaksi','terbayar','belumTerbayar',
            'orderCount','orderDikirim','orderBelumTerbayar','orderSudahTerbayar'
        ));
    }
}
