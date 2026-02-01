<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Koordinasi & Revisi - Revisi Produk</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper p-3" style="margin-left:0;">
    <div class="container-fluid">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
          <h3 class="mb-0">Koordinasi &amp; Revisi</h3>
          <div class="text-muted">Revisi Produk</div>
        </div>
        <a href="{{ route('salesadm.produk.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
      </div>

      <ol class="breadcrumb bg-transparent p-0 mb-3">
        <li class="breadcrumb-item"><a href="/salesadm">Home</a></li>
        <li class="breadcrumb-item">Koordinasi &amp; Revisi</li>
        <li class="breadcrumb-item active">Revisi Produk</li>
      </ol>

      <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('salesadm.koordinasi.feedbackAdmin') }}">Feedback Admin</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="{{ route('salesadm.koordinasi.revisiProduk') }}">Revisi Produk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('salesadm.koordinasi.notifikasiFollowUp') }}">Notifikasi &amp; Follow-Up</a>
        </li>
      </ul>

      <div class="card">
        <div class="card-body">
          <div class="alert alert-info">
            Produk bisa diproses ulang setelah diperbaiki dan revisi dikirim kembali ke Admin.
          </div>

          <div class="form-group">
            <label>Produk</label>
            <input type="text" class="form-control" placeholder="Cari / pilih produk...">
          </div>

          <div class="form-group">
            <label>Kolom Perbaikan oleh Sales</label>
            <textarea class="form-control" rows="6" placeholder="Tuliskan detail revisi yang dilakukan... (mis: update deskripsi, ganti foto, koreksi harga)"></textarea>
          </div>

          <div class="form-group">
            <label>Upload ulang dokumen / foto produk</label>
            <input type="file" class="form-control" multiple>
            <small class="text-muted">Upload file yang diperbarui (foto/dokumen).</small>
          </div>

          <button type="button" class="btn btn-success">Submit Revisi ke Admin (UI)</button>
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
