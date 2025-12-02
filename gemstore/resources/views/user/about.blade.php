@extends('layouts.user')

@section('content')
<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .fade-in { animation: fadeIn 0.8s ease-in-out forwards; }

    /* Card Buku */
    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .product-img {
        width: 100%;
        height: 280px;
        object-fit: contain;
        background: #f9fafb;
        padding: 12px;
    }

    .review-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .review-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
</style>

<div class="max-w-6xl mx-auto p-10 fade-in">

    {{-- Header --}}
    <h1 class="text-4xl font-bold mb-6 text-center">Tentang Website Perpustakaan</h1>
    <p class="text-lg mb-10 leading-relaxed text-center max-w-3xl mx-auto">
        Website ini adalah platform <strong>Perpustakaan Digital</strong> yang dirancang untuk mendukung literasi modern. 
        Tersedia fitur lengkap mulai dari pencarian, kategori, keranjang peminjaman, hingga riwayat transaksi.
    </p>

    {{-- Buku Pilihan --}}
    <h2 class="text-2xl font-semibold mb-6 text-center">📚 Buku Pilihan</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        @foreach($bukuRandom as $produk)
        <div class="product-card">
            <img src="{{ asset('storage/'.$produk->foto) }}" alt="{{ $produk->nama }}" class="product-img">

            <div class="p-5">
                <h3 class="text-lg font-semibold truncate">{{ $produk->nama }}</h3>
                <p class="text-gray-600 text-sm mt-2 line-clamp-3">{{ $produk->deskripsi }}</p>

                <p class="text-lg font-bold mt-3">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>

                {{-- Rating --}}
                <div class="flex items-center mt-2 text-yellow-500">
                    @for ($i = 0; $i < 5; $i++)
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5" viewBox="0 0 24 24">
                            <path d="M12 .587l3.668 7.431 8.2 1.193-5.934 5.782 1.401 8.178L12 18.897l-7.335 3.857 1.401-8.178L.132 9.211l8.2-1.193z"/>
                        </svg>
                    @endfor
                </div>

            
            </div>
        </div>
        @endforeach
    </div>

    {{-- Review Section --}}
    <h2 class="text-2xl font-semibold text-center mt-16 mb-6">💬 Apa Kata Mereka?</h2>
    <div class="grid md:grid-cols-3 gap-8">
        @php
            $reviews = [
                ["nama" => "Rina", "teks" => "Website ini sangat membantu saya mencari referensi kuliah!"],
                ["nama" => "Budi", "teks" => "Koleksinya lengkap dan mudah dipinjam, recommended 👍"],
                ["nama" => "Dewi", "teks" => "UI nya keren, serasa pakai aplikasi modern."],
            ];
        @endphp

        @foreach($reviews as $review)
        <div class="review-card">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 rounded-full bg-gray-400 flex items-center justify-center text-white font-bold">
                    {{ substr($review['nama'], 0, 1) }}
                </div>
                <span class="ml-3 font-semibold">{{ $review['nama'] }}</span>
            </div>
            <p class="text-gray-600 text-sm leading-relaxed">"{{ $review['teks'] }}"</p>
        </div>
        @endforeach
    </div>

 
</div>
@endsection
