<?php 

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Produk;

class CartController extends Controller 
{
    // Tampilkan isi keranjang
    public function index() {
        $items = Cart::with('produk')
            ->where('user_id', Auth::id())
            ->get();

        return view('user.cart', compact('items'));
    }

    // Tambah produk ke keranjang
    public function add(Request $request) {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($produk->stock <= 0) {
            return redirect()->back()->with('error', 'Produk ini sedang kehabisan stok.');
        }

        $cart = Cart::where('user_id', Auth::id())
            ->where('produk_id', $produk->id)
            ->first();

        if ($cart) {
            // Pastikan jumlah di cart tidak melebihi stok
            if ($cart->jumlah < $produk->stock) {
                $cart->jumlah += 1;
                $cart->save();
            } else {
                return redirect()->back()
                    ->with('error', 'Jumlah produk tidak boleh melebihi stok.');
            }
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'produk_id' => $produk->id,
                'jumlah' => 1,
            ]);
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Update jumlah produk di keranjang (increase / decrease)
    public function update(Request $request, $id) {
        $cart = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('produk')
            ->firstOrFail();

        $produk = $cart->produk;

        if ($request->action === 'increase') {
            if ($cart->jumlah < $produk->stock) {
                $cart->jumlah += 1;
                $cart->save();
            } else {
                return redirect()->back()
                    ->with('error', 'Stok produk sudah habis, tidak bisa menambah lagi.');
            }
        } elseif ($request->action === 'decrease') {
            if ($cart->jumlah > 1) {
                $cart->jumlah -= 1;
                $cart->save();
            } else {
                // Jika jumlah = 1 dan dikurangi, hapus dari cart
                $cart->delete();
            }
        }

        return redirect()->back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    // Hapus produk dari keranjang
    public function remove($id) {
        $cart = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if ($cart) {
            $cart->delete();
        }

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
