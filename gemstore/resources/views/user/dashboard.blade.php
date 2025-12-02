@extends('layouts.user')

@section('content')

    {{-- Header --}}
    <div class="text-center mb-10">
        <h1 class="text-4xl font-extrabold text-gray-800">
            Selamat Datang, {{ Auth::user()->name }}!
        </h1>
        <p class="text-gray-600 mt-2 text-lg">
            Temukan buku favoritmu di toko buku kami.
        </p>
    </div>

    {{-- Search Bar --}}
    <div class="flex justify-center mb-6">
        <form action="{{ route('user.dashboard') }}" method="GET"
              class="flex items-center bg-white rounded-xl shadow w-full max-w-md">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari buku..."
                   class="px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:outline-none w-full rounded-l-xl" />

            {{-- 🌸 Tombol Cari — PINK BRIGHT --}}
            <button type="submit"
                    class="px-4 py-2 bg-pink-400 text-white hover:bg-pink-500 text-sm rounded-r-xl transition">
                Cari
            </button>

        </form>
    </div>

    {{-- Kategori --}}
    <h2 class="text-2xl font-semibold text-gray-800 mb-4">Kategori Buku</h2>

    <div class="flex flex-wrap gap-3 mb-10">

        {{-- 🔸 Tombol Semua --}}
        <a href="{{ route('user.dashboard') }}"
           class="text-sm font-semibold px-4 py-2 rounded-full shadow
                {{ request('kategori') ? 'bg-white text-gray-800 hover:bg-yellow-100' : 'bg-yellow-200 text-gray-900' }}">
            Semua
        </a>

        @forelse($kategori as $kat)
            <a href="{{ route('user.dashboard', ['kategori' => $kat->id]) }}"
               class="text-sm font-semibold px-4 py-2 rounded-full shadow
                    {{ request('kategori') == $kat->id
                        ? 'bg-yellow-200 text-gray-900'
                        : 'bg-white text-gray-800 hover:bg-yellow-100'
                    }}">
                {{ $kat->nama }}
            </a>
        @empty
            <p class="text-gray-600">Belum ada kategori tersedia.</p>
        @endforelse
    </div>

    {{-- Produk --}}
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">🛍️ Daftar Buku</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        @forelse($produk as $item)
            @php
                $cartItem = $cart->where('produk_id', $item->id)->first();
            @endphp

            <div class="relative bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden flex flex-col">

                <img src="{{ asset('storage/' . $item->foto) }}"
                     alt="{{ $item->nama }}"
                     class="w-full h-[350px] object-cover object-top rounded-t-xl">

                <div class="p-4 flex-1 flex flex-col">
                    <h3 class="text-base font-semibold text-gray-800 truncate">{{ $item->nama }}</h3>

                    <p class="text-sm text-gray-500 mb-1">
                        Kategori:
                        <span class="font-medium text-gray-700">{{ $item->kategori->nama ?? '-' }}</span>
                    </p>

                    <p class="text-yellow-600 font-bold mb-2">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </p>

                    {{-- Stock --}}
                    <p class="mb-2">
                        <span class="text-sm font-semibold">Stock:</span>
                        @if ($item->stock > 0)
                            <span class="ml-2 px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                Tersedia ({{ $item->stock }})
                            </span>
                        @else
                            <span class="ml-2 px-2 py-1 bg-red-100 text-red-600 text-xs font-semibold rounded-full">
                                Habis
                            </span>
                        @endif
                    </p>

                    <p class="text-sm text-gray-600 flex-grow">
                        {{ \Illuminate\Support\Str::limit($item->deskripsi, 80) }}
                    </p>
                </div>

                {{-- Tombol --}}
                <div class="p-4 flex justify-between items-center">
                    @if ($item->stock <= 0)
                        <button disabled
                                class="bg-gray-400 text-white px-4 py-2 rounded-lg cursor-not-allowed w-full">
                            Habis
                        </button>
                    @else

                        @if ($cartItem)
                            <div class="flex items-center gap-2">

                                {{-- 🔻 Kurangi --}}
                                <form action="{{ route('user.cart.update', $cartItem->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="action" value="decrease">
                                    <button type="submit"
                                            class="bg-pink-600 hover:bg-pink-700 text-white px-3 py-1 rounded-lg">
                                        -
                                    </button>
                                </form>

                                <span class="font-semibold">{{ $cartItem->jumlah }}</span>

                                {{-- 🔺 Tambah --}}
                                <form action="{{ route('user.cart.update', $cartItem->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="action" value="increase">
                                    <button type="submit"
                                            class="bg-teal-700 hover:bg-teal-800 text-white px-3 py-1 rounded-lg">
                                        +
                                    </button>
                                </form>
                            </div>

                        @else

                            <form action="{{ route('user.cart.add') }}" method="POST" class="w-full">
                                @csrf
                                <input type="hidden" name="produk_id" value="{{ $item->id }}">
                                <button type="submit"
                                        class="bg-teal-700 hover:bg-teal-800 text-white px-4 py-2 rounded-lg w-full transition">
                                    Tambah ke Keranjang
                                </button>
                            </form>

                        @endif
                    @endif
                </div>
            </div>
        @empty
            <p class="text-gray-600 col-span-full">Tidak ada produk tersedia.</p>
        @endforelse
    </div>
</div>

{{-- SweetAlert --}}
@if(session('welcome'))
<script>
    Swal.fire({
        title: 'Halo, {{ Auth::user()->name }}!',
        html: `
            <p style="font-size:16px; color:#374151; margin-top:10px;">
                {{ session('welcome') }} <br>
                Selamat berbelanja dan temukan buku favoritmu!
            </p>
        `,
        background: '#fefce8',
        color: '#1f2937',
        confirmButtonText: 'Mulai Belanja',
        confirmButtonColor: '#10B981',
        showClass: { popup: 'animate__animated animate__zoomIn' },
        hideClass: { popup: 'animate__animated animate__zoomOut' }
    });
</script>
@endif

@endsection
