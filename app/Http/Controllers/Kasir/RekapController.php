<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        $query = Transaksi::query();
        if ($start) {
            $query->whereDate('created_at', '>=', $start);
        }
        if ($end) {
            $query->whereDate('created_at', '<=', $end);
        }

        if ($request->query('export') === 'csv') {
            $filename = 'rekap-penjualan-' . now()->format('Ymd_His') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $rows = $query->with('varian.produk')->orderBy('created_at','desc')->get();

            $callback = function () use ($rows) {
                $out = fopen('php://output', 'w');
                // Header
                fputcsv($out, ['Tanggal','Produk','Varian','Jumlah','Total Harga']);
                foreach ($rows as $trx) {
                    $produk = optional(optional($trx->varian)->produk)->nama;
                    $varian = trim((optional($trx->varian)->ukuran . ' ' . optional($trx->varian)->satuan));
                    fputcsv($out, [
                        $trx->created_at,
                        $produk,
                        $varian,
                        $trx->jumlah_varian,
                        number_format((float)$trx->total_harga, 2, '.', ''),
                    ]);
                }
                fclose($out);
            };

            return response()->stream($callback, 200, $headers);
        }

        $transaksis = $query->with('varian.produk')->latest()->paginate(20);

        $summary = [
            'jumlah_transaksi' => (clone $query)->count(),
            'total_item' => (clone $query)->sum('jumlah_varian'),
        ];

        return view('kasir.rekap.index', compact('transaksis','summary','start','end'));
    }
}
