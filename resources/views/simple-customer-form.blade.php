<!DOCTYPE html>
<html>
<head>
    <title>Simple Customer Form</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { padding: 8px; width: 300px; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; border-radius: 4px; }
        .error { color: red; margin-top: 10px; padding: 10px; background: #ffe6e6; border: 1px solid #ff9999; border-radius: 4px; }
        .success { color: green; margin-top: 10px; padding: 10px; background: #e6ffe6; border: 1px solid #99ff99; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Form Input Barang Customer</h2>
    
    @if($errors->any())
        <div class="error">
            <h4>Error:</h4>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('simple.customer.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="nama_barang">Nama Barang:</label>
            <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" required>
        </div>
        
        <div class="form-group">
            <label for="foto_barang">Foto Barang:</label>
            <input type="file" id="foto_barang" name="foto_barang" accept="image/*" required>
        </div>
        
        <div class="form-group">
            <label for="jumlah_barang">Jumlah Barang:</label>
            <input type="number" id="jumlah_barang" name="jumlah_barang" value="{{ old('jumlah_barang') }}" min="1" required>
        </div>
        
        <div class="form-group">
            <label for="harga">Harga Barang:</label>
            <input type="number" id="harga" name="harga" value="{{ old('harga') }}" min="0" step="0.01" required>
        </div>
        
        <div class="form-group">
            <button type="submit">Simpan Data</button>
            <a href="{{ route('test.customer') }}" style="margin-left: 10px;">Lihat Data</a>
        </div>
    </form>
</body>
</html>
