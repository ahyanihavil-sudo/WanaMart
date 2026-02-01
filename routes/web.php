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
// SalesAdm login (guest only) - without CSRF for testing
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
            if ($role === 'salesadm') {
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
    })->name('salesadm.login.submit')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
});
// SalesAdm product management (no delete) - admin or salesadm roles
Route::middleware(['auth','role:admin,salesadm'])->prefix('salesadm')->as('salesadm.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Salesadm\HomeController::class, 'index'])->name('home');
    Route::get('/produk', [\App\Http\Controllers\Salesadm\ProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/feedback-revisi', function () {
        return view('salesadm.produk.feedback_form');
    })->name('produk.feedbackForm');
    Route::get('/produk/create', [\App\Http\Controllers\Salesadm\ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [\App\Http\Controllers\Salesadm\ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{produk}/edit', [\App\Http\Controllers\Salesadm\ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{produk}', [\App\Http\Controllers\Salesadm\ProdukController::class, 'update'])->name('produk.update');
    Route::post('/produk/{produk}/update-status', [\App\Http\Controllers\Salesadm\ProdukController::class, 'updateStatus'])->name('produk.updateStatus');

    Route::get('/produk/{produk}/feedback', [\App\Http\Controllers\Salesadm\ProdukFeedbackController::class, 'show'])->name('produk.feedback');
    Route::post('/produk/{produk}/feedback/admin', [\App\Http\Controllers\Salesadm\ProdukFeedbackController::class, 'submitAdminFeedback'])->name('produk.feedback.admin');
    Route::post('/produk/{produk}/feedback/sales', [\App\Http\Controllers\Salesadm\ProdukFeedbackController::class, 'submitSalesRevision'])->name('produk.feedback.sales');

    Route::get('/koordinasi-revisi/feedback-admin', function () {
        return view('salesadm.koordinasi.feedback_admin');
    })->name('koordinasi.feedbackAdmin');
    Route::get('/koordinasi-revisi/checklist-kelayakan', function () {
        return view('salesadm.koordinasi.checklist_kelayakan');
    })->name('koordinasi.checklistKelayakan');
    Route::get('/koordinasi-revisi/revisi-produk', function () {
        return view('salesadm.koordinasi.revisi_produk');
    })->name('koordinasi.revisiProduk');
    Route::get('/koordinasi-revisi/riwayat-perubahan', function () {
        return view('salesadm.koordinasi.riwayat_perubahan');
    })->name('koordinasi.riwayatPerubahan');
    Route::get('/koordinasi-revisi/chat-sales-admin', function () {
        return view('salesadm.koordinasi.chat_sales_admin');
    })->name('koordinasi.chatSalesAdmin');
    Route::get('/koordinasi-revisi/diskusi-per-produk', function () {
        return view('salesadm.koordinasi.diskusi_per_produk');
    })->name('koordinasi.diskusiPerProduk');
    Route::get('/koordinasi-revisi/notifikasi-followup', function () {
        return view('salesadm.koordinasi.notifikasi_followup');
    })->name('koordinasi.notifikasiFollowUp');
    
    // Customer data management
    Route::get('/customer', [\App\Http\Controllers\Salesadm\CustomerController::class, 'index'])->name('customer.index');
    Route::get('/customer/create', [\App\Http\Controllers\Salesadm\CustomerController::class, 'create'])->name('customer.create');
    Route::post('/customer', [\App\Http\Controllers\Salesadm\CustomerController::class, 'store'])->name('customer.store');
    
    // Akun management
    Route::get('/akun', [\App\Http\Controllers\Salesadm\AkunController::class, 'edit'])->name('akun');
    Route::put('/akun', [\App\Http\Controllers\Salesadm\AkunController::class, 'update'])->name('akun.update');
    
    // Plan Beats
    Route::get('/planbeats', [\App\Http\Controllers\Salesadm\PlanBeatsController::class, 'index'])->name('planbeats');
});

// Temporary routes for testing without auth
Route::get('/test-customer', [\App\Http\Controllers\Salesadm\CustomerController::class, 'index'])->name('test.customer');
Route::get('/test-customer-create', [\App\Http\Controllers\Salesadm\CustomerController::class, 'create'])->name('test.customer.create');
Route::get('/simple-customer-form', function () {
    return view('simple-customer-form');
})->name('simple.customer.form');
Route::post('/simple-customer-store', [\App\Http\Controllers\Salesadm\CustomerController::class, 'store'])->name('simple.customer.store')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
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

    Route::get('/penjualan/{penjualan}', [\App\Http\Controllers\Kasir\PenjualanController::class, 'show'])->name('penjualan.show');

    // Persediaan
    Route::get('/persediaan', [\App\Http\Controllers\Kasir\PersediaanController::class, 'index'])->name('persediaan.index');
    Route::get('/persediaan/create', [\App\Http\Controllers\Kasir\PersediaanController::class, 'create'])->name('persediaan.create');
    Route::post('/persediaan', [\App\Http\Controllers\Kasir\PersediaanController::class, 'store'])->name('persediaan.store');

    // Rekapitulasi (export CSV with ?export=csv)
    Route::get('/rekap', [\App\Http\Controllers\Kasir\RekapController::class, 'index'])->name('rekap.index');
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
