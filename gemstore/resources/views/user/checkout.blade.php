@extends('layouts.user')

@section('content')
<div class="bg-pink-50 min-h-screen py-10 px-4">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-extrabold text-gray-800 mb-8 text-center">💳 Checkout Pesananmu</h1>

        @if ($items->count() > 0)
            {{-- Ringkasan Keranjang --}}
            <div class="bg-white rounded-xl shadow-md p-6 mb-6 text-gray-800">
                <h2 class="text-xl font-bold mb-4 border-b pb-2">📦 Ringkasan Pesanan</h2>

                <ul class="divide-y divide-gray-200 mb-4">
                    @php $total = 0; @endphp
                    @foreach ($items as $item)
                        <li class="py-3 flex justify-between items-center">
                            <span class="font-medium">{{ $item->produk->nama }}</span>
                            <span>Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</span>
                        </li>
                        @php $total += $item->produk->harga; @endphp
                    @endforeach
                </ul>

                <div class="text-right text-lg font-bold text-green-700">
                    Total Bayar: Rp {{ number_format($total, 0, ',', '.') }}
                </div>
            </div>

            {{-- Form Checkout --}}
            <form method="POST" action="{{ route('user.checkout.process') }}"
                  class="bg-white p-6 rounded-xl shadow space-y-6 text-gray-800">
                @csrf

                {{-- Alamat --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">📍 Alamat Pengiriman</label>
                    <textarea name="alamat" rows="3" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 resize-none"
                              placeholder="Masukkan alamat lengkap..."></textarea>
                </div>

                {{-- Telepon --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">📞 Nomor Telepon</label>
                    <input type="text" name="telepon" required pattern="[0-9]{10,15}" title="Masukkan hanya angka, minimal 10 digit"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                           placeholder="Contoh: 081234567890">
                </div>

                {{-- Metode Pembayaran --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">💰 Metode Pembayaran</label>
                    <select name="metode_pembayaran" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="">-- Pilih Metode --</option>
                        <option value="OVO">OVO</option>
                        <option value="Dana">Dana</option>
                        <option value="Gopay">Gopay</option>
                        <option value="ShopeePay">ShopeePay</option>
                    </select>
                </div>

                {{-- Info Transfer --}}
                <div class="bg-gray-100 p-4 rounded-lg border border-gray-200">
                    <p class="text-sm font-semibold">Silakan transfer ke nomor berikut:</p>
                    <p class="text-lg font-bold text-green-700 mt-1">0888 9618 054</p>
                    <p class="text-sm text-gray-600">Atas nama: Admin Toko Buku</p>
                </div>

                {{-- Tombol --}}
                <button type="submit"
                        class="w-full bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-3 rounded-full transition duration-200 shadow">
                    ✅ Konfirmasi dan Proses Pesanan
                </button>
            </form>
        @else
            <div class="bg-red-100 text-red-700 p-4 rounded shadow text-center font-semibold">
                🚫 Keranjang kosong. Tambahkan produk terlebih dahulu.
            </div>
        @endif
    </div>
</div>
@endsection
