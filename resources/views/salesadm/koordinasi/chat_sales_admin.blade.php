<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Koordinasi & Revisi - Chat Sales ↔ Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper p-3" style="margin-left:0;">
    <div class="container-fluid">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h3 class="mb-0">Chat Sales ↔ Admin</h3>
          <div class="text-muted">Komunikasi cepat tanpa keluar aplikasi (UI placeholder)</div>
        </div>
        <a href="{{ route('salesadm.produk.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
      </div>

      <div class="card">
        <div class="card-body">
          <div class="form-group">
            <label>Pilih Lawan Chat</label>
            <select class="form-control">
              <option>-- Pilih User --</option>
              <option>Admin</option>
              <option>Sales</option>
            </select>
          </div>

          <div class="border rounded p-3 mb-3" style="height:240px; overflow:auto; background:#f8f9fa;">
            <div class="text-muted">Placeholder chat history...</div>
          </div>

          <div class="form-group">
            <label>Pesan</label>
            <textarea class="form-control" rows="2" placeholder="Tulis pesan... (mention @user nanti)"></textarea>
          </div>
          <div class="form-group">
            <label>Lampiran (opsional)</label>
            <input type="file" class="form-control">
          </div>
          <button type="button" class="btn btn-primary">Kirim (UI)</button>
          <small class="text-muted d-block mt-2">Nanti: mention, notifikasi, dan upload file pendukung.</small>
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
