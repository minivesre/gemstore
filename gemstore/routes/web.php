<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Middleware\RoleMiddleware;

// Auth Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Admin Controllers
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminAboutController;

// User Controllers
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\PDFController;
use App\Http\Controllers\User\TransactionController;
use App\Http\Controllers\User\UserAboutController;


// Chat Controller
use App\Http\Controllers\ChatController;

// Default Landing Page
Route::get('/', function () {
    return view('welcome');
});

// ==========================
// Auth Routes
// ==========================
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Auth::routes();

// Redirect after login
Route::get('/redirect', function () {
    $role = Auth::user()->role ?? null;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'user') {
        return redirect()->route('user.dashboard');
    }

    return redirect('/login');
});

// ==========================
// Admin Routes
// ==========================
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function (Request $request) {
        (new RoleMiddleware)->handle($request, function () {}, 'admin');
        return view('admin.dashboard');
    })->name('dashboard');

    // Produk & Kategori
    Route::resource('produk', ProdukController::class);
    Route::resource('kategori', KategoriController::class);

    // About Us Admin (langsung return view tanpa controller)
    Route::get('/about', [AdminAboutController::class, 'index'])->name('about');


    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    // Chat admin
    Route::get('/chat', [ChatController::class, 'index'])->name('users.chat');
    Route::post('/chat/send', [ChatController::class, 'store'])->name('users.chat.send');

    // Transactions View & Confirm
    Route::get('/transactions', function () {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $transactions = \App\Models\Transaction::with(['user', 'items.produk'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.transactions.index', compact('transactions'));
    })->name('transactions.index');

    Route::post('/transactions/konfirmasi/{id}', function ($id) {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $transaction = \App\Models\Transaction::findOrFail($id);
        $transaction->update(['status' => 'dikirim']);

        return redirect()->back()->with('success', 'Transaksi dikonfirmasi!');
    })->name('transactions.konfirmasi');
});

// ==========================
// User Routes
// ==========================
Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // About Us User (langsung return view tanpa controller)
       Route::get('/about', [UserAboutController::class, 'index'])->name('about');

    // Chat user
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::post('/chat/send', [ChatController::class, 'store'])->name('chat.send');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{id}/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout & Transactions
    Route::get('/checkout', [TransactionController::class, 'checkoutForm'])->name('checkout.form');
    Route::post('/checkout', [TransactionController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions');
    Route::post('/transactions/selesai/{id}', [TransactionController::class, 'terimaPesanan'])->name('transactions.selesai');

    // Cetak Struk
    Route::get('/struk/{id}', [PDFController::class, 'cetakStruk'])->name('struk');
});

// ==========================
// Global Chat (opsional)
// ==========================
Route::middleware('auth')->group(function () {
   Route::get('/chat', [ChatController::class, 'index'])->name('user.chat');
    Route::post('/chat/send', [ChatController::class, 'store'])->name('user.chat.send');
    Route::post('/chat/chatbot', [ChatController::class, 'chatbot'])->name('chat.chatbot');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
