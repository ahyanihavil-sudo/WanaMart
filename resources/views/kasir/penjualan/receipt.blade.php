<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Struk Pembayaran</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <style>
    @media print {
      .no-print { display: none !important; }
      body { background: #fff; }
    }
  </style>
</head>
<body class="hold-transition">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Struk Pembayaran</h4>
    <div class="no-print">
      <a href="{{ route('kasir.penjualan.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
      <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="fas fa-print"></i> Cetak</button>
    </div>
  </div>

  <div class="card">
    <div class="card-body p-3">
      <div class="row">
        <div class="col-md-6">
          <p class="mb-1"><strong>Tanggal</strong>: {{ $printed_at }}</p>
        </div>
        <div class="col-md-6 text-md-right">
          <p class="mb-1"><strong>Total</strong>: Rp {{ number_format($total,0,',','.') }}</p>
          <p class="mb-1"><strong>Uang Diterima</strong>: Rp {{ number_format($amount_received,0,',','.') }}</p>
          <p class="mb-0"><strong>Kembalian</strong>: Rp {{ number_format($change,0,',','.') }}</p>
        </div>
      </div>
      <hr>
      <div class="table-responsive">
        <table class="table table-sm table-striped">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Varian</th>
              <th class="text-right">Harga</th>
              <th class="text-center">Qty</th>
              <th class="text-right">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach($items as $row)
              @php($sub = ($row['harga'] ?? 0) * ($row['jumlah_varian'] ?? 0))
              <tr>
                <td>{{ $row['nama_produk'] }}</td>
                <td>{{ $row['ukuran'] }} {{ $row['satuan'] }}</td>
                <td class="text-right">Rp {{ number_format($row['harga'] ?? 0,0,',','.') }}</td>
                <td class="text-center">{{ $row['jumlah_varian'] }}</td>
                <td class="text-right">Rp {{ number_format($sub,0,',','.') }}</td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <th colspan="4" class="text-right">Total</th>
              <th class="text-right">Rp {{ number_format($total,0,',','.') }}</th>
            </tr>
            <tr>
              <th colspan="4" class="text-right">Uang Diterima</th>
              <th class="text-right">Rp {{ number_format($amount_received,0,',','.') }}</th>
            </tr>
            <tr>
              <th colspan="4" class="text-right">Kembalian</th>
              <th class="text-right">Rp {{ number_format($change,0,',','.') }}</th>
            </tr>
          </tfoot>
        </table>
      </div>
      <p class="text-center mt-3">Terima kasih atas pembelian Anda.</p>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
