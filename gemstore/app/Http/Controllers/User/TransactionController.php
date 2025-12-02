<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function checkoutForm()
    {
        $items = Cart::with('produk')
            ->where('user_id', Auth::id())
            ->get();

        return view('user.checkout', compact('items'));
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'alamat'            => 'required|string',
            'telepon'           => 'required|string|regex:/^[0-9]{10,15}$/',
            'metode_pembayaran' => 'required|string',
        ]);

        $user  = Auth::user();
        $items = $user->cart()->with('produk')->get();

        if ($items->isEmpty()) {
            return redirect()->route('user.cart')->with('error', 'Keranjang kosong!');
        }

        $total = $items->sum(fn($item) => $item->produk->harga * $item->jumlah);

        try {
            DB::transaction(function () use ($user, $items, $request, $total) {
                // Simpan transaksi utama
                $transaction = Transaction::create([
                    'user_id'          => $user->id,
                    'alamat'           => $request->alamat,
                    'telepon'          => $request->telepon,
                    'metode_pembayaran'=> $request->metode_pembayaran, // konsisten
                    'status'           => 'pending',
                    'total'            => $total,
                ]);

                // Simpan detail item & kurangi stok produk
                foreach ($items as $item) {
                    $produk = $item->produk;

                    // Cek stok cukup atau tidak
                    if ($produk->stock < $item->jumlah) {
                        throw new \Exception("Stok {$produk->nama} tidak mencukupi. Tersisa {$produk->stock}");
                    }

                    // Kurangi stok produk
                    $produk->decrement('stock', $item->jumlah);

                    // Simpan detail transaksi
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'produk_id'      => $produk->id,
                        'jumlah'         => $item->jumlah,
                        'harga'          => $produk->harga,
                    ]);
                }

                // Kosongkan keranjang user
                $user->cart()->delete();
            });

            return redirect()->route('user.transactions')
                ->with('success', 'Checkout berhasil! Pesanan sedang diproses.');
        } catch (\Exception $e) {
            return redirect()->route('user.cart')
                ->with('error', 'Terjadi kesalahan saat checkout: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with('items.produk')
            ->latest()
            ->get();

        return view('user.transactions', ['transaksi' => $transactions]);
    }

    public function terimaPesanan($id)
    {
        $transaction = Transaction::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $transaction->update(['status' => 'selesai']);

        return back()->with('success', 'Pesanan selesai.');
    }
}
