<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\MarketController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', [MarketController::class, 'index'])->name('market.index');
// Public landing page
Route::get('/salesadm', function () {
    return view('salesadm');
})->name('salesadm');
// SalesAdm login (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/salesadm/login', function () {
        return view('salesadm.login');
    })->name('salesadm.login');

    Route::post('/salesadm/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $role = optional(auth()->user())->role;
            if ($role === 'admin') {
                return redirect()->intended(route('salesadm.produk.index'));
            }
            if ($role === 'kasir') {
                return redirect()->intended(route('kasir.dashboard'));
            }
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email','remember'));
    })->name('salesadm.login.submit');
});
// SalesAdm product management (no delete) - admin or salesadm roles
Route::middleware(['auth','role:admin,salesadm'])->prefix('salesadm')->as('salesadm.')->group(function () {
    Route::get('/produk', [\App\Http\Controllers\Salesadm\ProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/create', [\App\Http\Controllers\Salesadm\ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [\App\Http\Controllers\Salesadm\ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{produk}/edit', [\App\Http\Controllers\Salesadm\ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{produk}', [\App\Http\Controllers\Salesadm\ProdukController::class, 'update'])->name('produk.update');
});
Route::get('/produk/{produk}', [MarketController::class, 'showProduk'])->name('market.produk.show');
Route::get('/cart', function () { return view('market.cart'); })->name('market.cart');
Route::get('/customer/register', [CustomerController::class, 'create'])->name('customer.register');
Route::post('/customer/register', [CustomerController::class, 'store'])->name('customer.register.store');

Route::get('/admin', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
})->name('admin.entry');

// TEMP DEBUG: remove after verification
Route::get('/__debug', function () {
    return response()->json([
        'database.default' => config('database.default'),
        'db_driver' => DB::connection()->getDriverName(),
        'session.driver' => config('session.driver'),
        'env.DB_CONNECTION' => env('DB_CONNECTION'),
    ]);
});

// Kasir auth routes (separate login for kasir)
Route::middleware('guest')->group(function () {
    Route::get('/kasir', function () {
        return view('kasir.login');
    })->name('kasir.login');

    Route::post('/kasir/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            if (auth()->user()->role === 'kasir') {
                return redirect()->intended(route('kasir.dashboard'));
            }
            // Logout if not kasir
            Auth::logout();
        }

        return back()->withErrors([
            'email' => 'Email atau password salah, atau akun bukan kasir.',
        ])->withInput($request->only('email','remember'));
    })->name('kasir.login.submit');
});

// Kasir routes (only for role kasir)
Route::middleware(['auth','role:kasir'])->prefix('kasir')->as('kasir.')->group(function () {
    Route::get('/dashboard', function () {
        return view('kasir.dashboard');
    })->name('dashboard');

    // Penjualan
    Route::get('/penjualan', [\App\Http\Controllers\Kasir\PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/create', [\App\Http\Controllers\Kasir\PenjualanController::class, 'create'])->name('penjualan.create');
    Route::post('/penjualan', [\App\Http\Controllers\Kasir\PenjualanController::class, 'store'])->name('penjualan.store');

    // Cart-based multi product transaction (define before dynamic route below)
    Route::get('/penjualan/cart', [\App\Http\Controllers\Kasir\PenjualanController::class, 'cart'])->name('penjualan.cart');
    Route::get('/penjualan/cart/checkout', [\App\Http\Controllers\Kasir\PenjualanController::class, 'checkout'])->name('penjualan.cart.checkout');
    Route::post('/penjualan/cart/add', [\App\Http\Controllers\Kasir\PenjualanController::class, 'addItem'])->name('penjualan.cart.add');
    Route::post('/penjualan/cart/remove/{varianId}', [\App\Http\Controllers\Kasir\PenjualanController::class, 'removeItem'])->name('penjualan.cart.remove');
    Route::post('/penjualan/cart/clear', [\App\Http\Controllers\Kasir\PenjualanController::class, 'clearCart'])->name('penjualan.cart.clear');
    Route::post('/penjualan/cart/finalize', [\App\Http\Controllers\Kasir\PenjualanController::class, 'finalize'])->name('penjualan.cart.finalize');
    
    // Barcode and search functionality
    Route::get('/penjualan/search-barcode', [\App\Http\Controllers\Kasir\PenjualanController::class, 'searchByBarcode'])->name('penjualan.search-barcode');
    Route::get('/penjualan/search-product', [\App\Http\Controllers\Kasir\PenjualanController::class, 'searchProduct'])->name('penjualan.search-product');

    Route::get('/penjualan/{penjualan}', [\App\Http\Controllers\Kasir\PenjualanController::class, 'show'])->name('penjualan.show');

    // Persediaan
    Route::get('/persediaan', [\App\Http\Controllers\Kasir\PersediaanController::class, 'index'])->name('persediaan.index');
    Route::get('/persediaan/create', [\App\Http\Controllers\Kasir\PersediaanController::class, 'create'])->name('persediaan.create');
    Route::post('/persediaan', [\App\Http\Controllers\Kasir\PersediaanController::class, 'store'])->name('persediaan.store');

    // Rekapitulasi (export CSV with ?export=csv)
    Route::get('/rekap', [\App\Http\Controllers\Kasir\RekapController::class, 'index'])->name('rekap.index');

    // Transaksi - Point of Sale System
    Route::get('/transaksi', [\App\Http\Controllers\Kasir\TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi/add', [\App\Http\Controllers\Kasir\TransaksiController::class, 'addToCart'])->name('transaksi.add');
    Route::post('/transaksi/update', [\App\Http\Controllers\Kasir\TransaksiController::class, 'updateCart'])->name('transaksi.update');
    Route::post('/transaksi/remove/{varianId}', [\App\Http\Controllers\Kasir\TransaksiController::class, 'removeFromCart'])->name('transaksi.remove');
    Route::post('/transaksi/clear', [\App\Http\Controllers\Kasir\TransaksiController::class, 'clearCart'])->name('transaksi.clear');
    Route::post('/transaksi/pay', [\App\Http\Controllers\Kasir\TransaksiController::class, 'processPayment'])->name('transaksi.pay');
    Route::get('/transaksi/search', [\App\Http\Controllers\Kasir\TransaksiController::class, 'searchProduct'])->name('transaksi.search');

    // Riwayat Transaksi - Transaction History
    Route::get('/riwayat-transaksi', [\App\Http\Controllers\Kasir\RiwayatTransaksiController::class, 'index'])->name('riwayat-transaksi.index');
    Route::get('/riwayat-transaksi/{riwayat_transaksi}', [\App\Http\Controllers\Kasir\RiwayatTransaksiController::class, 'show'])->name('riwayat-transaksi.show');
    Route::get('/riwayat-transaksi/{riwayat_transaksi}/struk', [\App\Http\Controllers\Kasir\RiwayatTransaksiController::class, 'printStruk'])->name('riwayat-transaksi.struk');
    Route::get('/riwayat-transaksi/export/pdf', [\App\Http\Controllers\Kasir\RiwayatTransaksiController::class, 'exportPdf'])->name('riwayat-transaksi.export');
    Route::get('/riwayat-transaksi/stats', [\App\Http\Controllers\Kasir\RiwayatTransaksiController::class, 'getStats'])->name('riwayat-transaksi.stats');

    // Stok Menipis - Stock Monitoring (Read-Only)
    Route::get('/stok-menipis', [\App\Http\Controllers\Kasir\StokMenipisController::class, 'index'])->name('stok-menipis.index');
    Route::get('/stok-menipis/{produk}', [\App\Http\Controllers\Kasir\StokMenipisController::class, 'detail'])->name('stok-menipis.detail');
    Route::get('/stok-menipis/refresh', [\App\Http\Controllers\Kasir\StokMenipisController::class, 'refresh'])->name('stok-menipis.refresh');
    Route::get('/stok-menipis/alerts', [\App\Http\Controllers\Kasir\StokMenipisController::class, 'getAlerts'])->name('stok-menipis.alerts');

    // Laporan Metode Pembayaran - Payment Method Reports (Read-Only)
    Route::get('/laporan-metode-pembayaran', [\App\Http\Controllers\Kasir\LaporanMetodePembayaranController::class, 'index'])->name('laporan-metode-pembayaran.index');
    Route::get('/laporan-metode-pembayaran/export', [\App\Http\Controllers\Kasir\LaporanMetodePembayaranController::class, 'exportPdf'])->name('laporan-metode-pembayaran.export');
    Route::get('/laporan-metode-pembayaran/print', [\App\Http\Controllers\Kasir\LaporanMetodePembayaranController::class, 'print'])->name('laporan-metode-pembayaran.print');
    Route::get('/laporan-metode-pembayaran/chart-data', [\App\Http\Controllers\Kasir\LaporanMetodePembayaranController::class, 'getChartData'])->name('laporan-metode-pembayaran.chart-data');
    Route::get('/laporan-metode-pembayaran/weekly', [\App\Http\Controllers\Kasir\LaporanMetodePembayaranController::class, 'getWeeklyComparison'])->name('laporan-metode-pembayaran.weekly');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes (only for role admin)
Route::middleware(['auth','role:admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('produk', ProdukController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('users', UserController::class);
    Route::resource('program', ProgramController::class);
    Route::resource('menus', MenuController::class);
});

// Customer login routes for marketplace
Route::get('/customer/login', function () {
    // Simple GET route so route('customer.login') exists (used by links/buttons in view).
    // Adjust to return a view if you create a dedicated customer login page.
    return redirect()->route('market.index');
})->name('customer.login');

Route::post('/customer/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required','email'],
        'password' => ['required'],
    ]);

    $remember = $request->boolean('remember');

    if (Auth::attempt($credentials, $remember)) {
        $request->session()->regenerate();
        return redirect()->intended(route('market.index'));
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->withInput($request->only('email','remember'));
})->name('customer.login.submit');

require __DIR__.'/auth.php';
