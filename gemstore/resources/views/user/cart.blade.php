@extends('layouts.user')

@section('content')
    <div class="max-w-5xl mx-auto">
        {{-- Header --}}
        <h1 class="text-3xl font-extrabold text-gray-800 mb-8 text-center">🛒 Keranjang Belanja</h1>

        {{-- Notifikasi --}}
        @if (session('success'))
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    timer: 1800,
                    showConfirmButton: false
                });
            </script>
        @endif

        @if ($items->count())
            <div class="bg-white p-6 rounded-xl shadow-xl overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead>
                        <tr class="text-sm font-bold text-gray-700 border-b border-gray-300 uppercase">
                            <th class="py-3">📷</th>
                            <th class="py-3">Judul Buku</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3 text-center">Jumlah</th>
                            <th class="py-3 text-center">Subtotal</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach ($items as $item)
                            @php 
                                $subtotal = $item->produk->harga * $item->jumlah;
                                $total += $subtotal;
                            @endphp
                            <tr class="border-b border-gray-200 hover:bg-gray-100 transition">
                                {{-- Foto Produk --}}
                                <td class="py-4 w-20">
                                    <img src="{{ asset('storage/' . $item->produk->foto) }}"
                                         alt="{{ $item->produk->nama }}"
                                         class="w-16 h-20 object-cover rounded-md shadow">
                                </td>

                                {{-- Nama Produk --}}
                                <td class="py-4 text-gray-800 font-semibold">
                                    {{ $item->produk->nama }}
                                </td>

                                {{-- Harga --}}
                                <td class="py-4 text-gray-600">
                                    Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                                </td>

                                {{-- Jumlah dengan tombol +/- --}}
                                <td class="py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        {{-- Tombol Kurangi --}}
                                        <form action="{{ route('user.cart.update', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="decrease">
                                            <button type="submit" class="bg-gray-200 hover:bg-gray-300 px-2 py-1 rounded">−</button>
                                        </form>

                                        <span class="font-bold">{{ $item->jumlah }}</span>

                                        {{-- Tombol Tambah --}}
                                        <form action="{{ route('user.cart.update', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="increase">
                                            <button type="submit" class="bg-gray-200 hover:bg-gray-300 px-2 py-1 rounded">+</button>
                                        </form>
                                    </div>
                                </td>

                                {{-- Subtotal --}}
                                <td class="py-4 text-center text-gray-700 font-semibold">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </td>

                                {{-- Hapus Produk --}}
                                <td class="py-4 text-center">
                                    <form method="POST" action="{{ route('user.cart.remove', $item->id) }}" class="inline-block delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="text-red-600 hover:text-red-800 font-bold delete-btn">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Total Harga --}}
                <div class="mt-6 flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-800">
                        Total: Rp {{ number_format($total, 0, ',', '.') }}
                    </h2>
                    <a href="{{ route('user.checkout.form') }}"
                       class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 px-6 py-2 rounded-full font-bold shadow transition">
                        ✅ Checkout Sekarang
                    </a>
                </div>
            </div>
        @else
            <div class="text-center text-gray-700 text-lg font-medium mt-10">
                🧺 Keranjangmu masih kosong, yuk tambahkan buku ke keranjang!
            </div>
        @endif
    </div>
</div>

{{-- SweetAlert2 untuk konfirmasi hapus --}}
<script>
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {
            const form = this.closest('form');
            Swal.fire({
                title: 'Hapus Produk?',
                text: "Produk akan dihapus dari keranjang!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
