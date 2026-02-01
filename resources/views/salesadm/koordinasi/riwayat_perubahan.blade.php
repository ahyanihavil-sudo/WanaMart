<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Koordinasi & Revisi - Riwayat Perubahan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper p-3" style="margin-left:0;">
    <div class="container-fluid">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h3 class="mb-0">Riwayat Perubahan Dokumen</h3>
          <div class="text-muted">Versi dokumen, timestamp, dan pelaku (UI saja)</div>
        </div>
        <a href="{{ route('salesadm.produk.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
      </div>

      <div class="card">
        <div class="card-body">
          <div class="form-group">
            <label>Produk</label>
            <input type="text" class="form-control" placeholder="Cari / pilih produk...">
          </div>

          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Versi</th>
                  <th>Dokumen / File</th>
                  <th>Timestamp</th>
                  <th>Diubah Oleh</th>
                  <th>Catatan</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-muted">-</td>
                  <td class="text-muted">-</td>
                  <td class="text-muted">-</td>
                  <td class="text-muted">-</td>
                  <td class="text-muted">-</td>
                </tr>
              </tbody>
            </table>
          </div>

          <small class="text-muted">Tujuan: menghindari revisi ganda atau dokumen hilang.</small>
        </div>
      </div>

    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
