<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi - {{ $riwayat_transaksi->nomor_transaksi }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            padding: 20px;
            background: white;
        }
        
        .struk-container {
            max-width: 400px;
            margin: 0 auto;
            background: white;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        
        .header h1 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 10px;
            margin: 2px 0;
        }
        
        .transaction-info {
            margin-bottom: 15px;
        }
        
        .transaction-info div {
            margin: 3px 0;
        }
        
        .items-table {
            width: 100%;
            margin: 15px 0;
            border-collapse: collapse;
        }
        
        .items-table th,
        .items-table td {
            padding: 3px 0;
            text-align: left;
            vertical-align: top;
        }
        
        .items-table th {
            border-bottom: 1px solid #000;
            font-weight: bold;
        }
        
        .items-table td:nth-child(2),
        .items-table td:nth-child(3),
        .items-table td:nth-child(4) {
            text-align: right;
        }
        
        .total-section {
            border-top: 1px dashed #000;
            border-bottom: 2px dashed #000;
            padding: 10px 0;
            margin: 15px 0;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            font-weight: bold;
        }
        
        .payment-info {
            margin: 15px 0;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px dashed #000;
        }
        
        .footer p {
            font-size: 10px;
            margin: 2px 0;
        }
        
        .barcode {
            text-align: center;
            margin: 10px 0;
            font-family: 'Libre Barcode 39', cursive;
            font-size: 24px;
        }
        
        @media print {
            body {
                padding: 0;
            }
            
            .struk-container {
                margin: 0;
                max-width: 100%;
            }
            
            .no-print {
                display: none !important;
            }
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="struk-container">
        <!-- Header -->
        <div class="header">
            <h1>SALURAN LUKA INDONESIA</h1>
            <p>Jl. Contoh Alamat No. 123</p>
            <p>Telp: (021) 1234-5678</p>
            <p>================================</p>
        </div>

        <!-- Transaction Info -->
        <div class="transaction-info">
            <div><strong>NO. TRANSAKSI:</strong> {{ $riwayat_transaksi->nomor_transaksi }}</div>
            <div><strong>TANGGAL:</strong> {{ $riwayat_transaksi->created_at->format('d/m/Y H:i:s') }}</div>
            <div><strong>KASIR:</strong> {{ $riwayat_transaksi->user?->name ?? 'Tidak diketahui' }}</div>
            <div><strong>METODE:</strong> {{ strtoupper($riwayat_transaksi->metode_bayar ?? '-') }}</div>
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th width="40%">Produk</th>
                    <th width="15%" style="text-align: center;">Qty</th>
                    <th width="20%" style="text-align: right;">Harga</th>
                    <th width="25%" style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($relatedTransactions as $item)
                    <tr>
                        <td>
                            {{ $item->varian?->produk?->nama ?? 'Produk tidak diketahui' }}
                            @if($item->varian?->ukuran || $item->varian?->satuan)
                                <br>
                                <small>{{ $item->varian?->ukuran ? $item->varian->ukuran . ' ' : '' }}{{ $item->varian?->satuan }}</small>
                            @endif
                        </td>
                        <td style="text-align: center;">{{ $item->jumlah_varian }}</td>
                        <td style="text-align: right;">{{ number_format($item->total_harga / $item->jumlah_varian, 0, ',', '.') }}</td>
                        <td style="text-align: right;">{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">-- Tidak ada item --</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Total Section -->
        <div class="total-section">
            <div class="total-row">
                <span>TOTAL ITEM:</span>
                <span>{{ $relatedTransactions->sum('jumlah_varian') }}</span>
            </div>
            <div class="total-row">
                <span>TOTAL BAYAR:</span>
                <span>Rp {{ number_format($totalBelanja, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Payment Info -->
        @if($riwayat_transaksi->metode_bayar === 'tunai')
            <div class="payment-info">
                <div><strong>TUNAI:</strong> Rp {{ number_format($totalBelanja, 0, ',', '.') }}</div>
                <div><strong>KEMBALIAN:</strong> Rp 0</div>
            </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p>================================</p>
            <p><strong>TERIMA KASIH</strong></p>
            <p>Barang yang sudah dibeli</p>
            <p>tidak dapat dikembalikan</p>
            <p>================================</p>
            <p>Simpan struk ini sebagai</p>
            <p>bukti pembayaran yang sah</p>
            
            <div class="barcode">
                {{ $riwayat_transaksi->nomor_transaksi }}
            </div>
            
            <p class="no-print">
                <small>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</small>
            </p>
        </div>
    </div>

    <!-- Print Button (Hidden when printing) -->
    <div class="no-print" style="text-align: center; margin: 20px 0;">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print"></i> Cetak Struk
        </button>
        <button onclick="window.close()" class="btn btn-secondary ml-2">
            <i class="fas fa-times"></i> Tutup
        </button>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
        
        // Close window after printing
        window.onafterprint = function() {
            setTimeout(function() {
                window.close();
            }, 1000);
        };
    </script>
</body>
</html>
