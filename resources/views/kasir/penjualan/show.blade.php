<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Struk Penjualan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    @media print {
      .no-print { display: none !important; }
    }
    .receipt { max-width: 600px; margin: 24px auto; border: 1px dashed #ccc; padding: 16px; }
  </style>
</head>
<body>
<div class="receipt">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Struk Penjualan</h5>
    <small>{{ $penjualan->created_at }}</small>
  </div>
  <hr>
  <div class="mb-2"><strong>Produk</strong><br>{{ optional(optional($penjualan->varian)->produk)->nama }}</div>
  <div class="mb-2"><strong>Varian</strong><br>{{ optional($penjualan->varian)->ukuran }} {{ optional($penjualan->varian)->satuan }}</div>
  <div class="mb-2"><strong>Harga Satuan</strong><br>Rp {{ number_format((float)optional($penjualan->varian)->harga_jual_ecer, 0, ',', '.') }}</div>
  <div class="mb-2"><strong>Jumlah</strong><br>{{ $penjualan->jumlah_varian }}</div>
  <div class="mb-2"><strong>Total Harga</strong><br>Rp {{ number_format((float)$penjualan->total_harga, 0, ',', '.') }}</div>
  <div class="mb-2"><strong>Status Bayar</strong><br>{{ strtoupper($penjualan->status_bayar) }}</div>
  <hr>
  <div class="d-flex justify-content-between no-print">
    <a class="btn btn-secondary" href="{{ route('kasir.penjualan.index') }}">Kembali</a>
    <button class="btn btn-primary" onclick="window.print()">Cetak</button>
  </div>
</div>
</body>
</html>
