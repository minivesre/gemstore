<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Cart; 
use App\Models\Kategori;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        // ambil query produk
        $produk = Produk::query()
            ->when($request->search, fn($q) => $q->where('nama', 'like', '%' . $request->search . '%'))
            ->when($request->kategori, fn($q) => $q->where('kategori_id', $request->kategori))
            ->with('kategori') // relasi kategori
            ->latest()
            ->get();

        // ambil semua kategori
        $kategori = Kategori::all();

        // ambil keranjang milik user yang sedang login
        $cart = Cart::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        // kirim semua data ke view
        return view('user.dashboard', compact('produk', 'kategori', 'cart'));
    }
}
