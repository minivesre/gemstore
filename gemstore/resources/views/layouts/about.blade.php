@extends('layouts.app')

@section('content')
<div class="container mx-auto my-10 px-4">
    {{-- Header --}}
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold mb-3 text-gray-800">Tentang Kami</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Perpustakaan digital kami menyediakan berbagai koleksi buku berkualitas untuk mendukung literasi dan pengetahuan masyarakat. Nikmati pengalaman membaca yang mudah dan menyenangkan!
        </p>
    </div>

    {{-- Buku Pilihan --}}
    <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">📚 Buku Pilihan Kami</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach($bukuRandom as $buku)
        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 duration-300">
            {{-- Gambar --}}
            <div class="overflow-hidden rounded-t-xl">
                <img src="{{ asset('storage/' . $buku->foto) }}" alt="{{ $buku->nama }}" class="w-full h-60 object-cover transition-transform duration-500 hover:scale-105">
            </div>

            {{-- Konten --}}
            <div class="p-5 flex flex-col justify-between h-full">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2 truncate">{{ $buku->nama }}</h3>
                    <p class="text-gray-500 text-sm mb-3">{{ Str::limit($buku->deskripsi, 100) }}</p>
                </div>

                <div class="mt-auto">
                    <div class="flex items-center justify-between">
                        <p class="text-emerald-600 font-bold text-lg">Rp {{ number_format($buku->harga, 0, ',', '.') }}</p>
                        <span class="bg-yellow-400 text-white text-xs font-semibold px-2 py-1 rounded">⭐ 4.5</span>
                    </div>
                    <button class="mt-3 w-full bg-emerald-600 text-white font-semibold py-2 rounded hover:bg-emerald-700 transition">
                        Pinjam Sekarang
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Review Section --}}
    <h2 class="text-2xl font-semibold text-gray-800 mt-16 mb-6 text-center">💬 Apa Kata Mereka?</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        @php
            $reviews = [
                ["nama" => "Rina", "teks" => "Website ini sangat membantu saya mencari referensi kuliah!"],
                ["nama" => "Budi", "teks" => "Koleksinya lengkap dan mudah dipinjam, recommended 👍"],
                ["nama" => "Dewi", "teks" => "UI nya keren, serasa pakai aplikasi modern."],
            ];
        @endphp
        @foreach($reviews as $review)
        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition duration-300">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 rounded-full bg-emerald-600 flex items-center justify-center text-white font-bold mr-3">
                    {{ substr($review['nama'],0,1) }}
                </div>
                <span class="font-semibold text-gray-800">{{ $review['nama'] }}</span>
            </div>
            <p class="text-gray-600 text-sm leading-relaxed">"{{ $review['teks'] }}"</p>
        </div>
        @endforeach
    </div>

    
</div>
@endsection
