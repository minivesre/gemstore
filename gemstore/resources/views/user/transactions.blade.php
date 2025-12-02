@extends('layouts.user')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-3xl font-bold text-black mb-10 text-center">📦 Riwayat Transaksi</h2>

    @forelse($transaksi as $trx)
        <div class="bg-white rounded-xl p-6 mb-6 shadow-lg border-l-8 transition duration-300
            @if($trx->status === 'pending') border-yellow-400 
            @elseif($trx->status === 'dikirim') border-blue-400 
            @elseif($trx->status === 'selesai') border-green-400 
            @else border-gray-300 @endif">

            <div class="flex flex-col md:flex-row md:justify-between md:items-start">
                {{-- Informasi transaksi --}}
                <div class="mb-4 md:mb-0">
                    <p class="text-xl font-bold text-gray-800 mb-1">🧾 Invoice #{{ $trx->id }}</p>
                    <p class="text-sm text-gray-500">🕒 Tanggal: {{ $trx->created_at->format('d M Y, H:i') }}</p>

                    <p class="mt-2">
                        <span class="font-medium text-gray-600">Status:</span>
                        <span class="inline-flex items-center gap-1 px-3 py-1 text-sm rounded-full font-semibold
                            @if($trx->status === 'pending') bg-yellow-100 text-yellow-800 
                            @elseif($trx->status === 'dikirim') bg-blue-100 text-blue-800 
                            @elseif($trx->status === 'selesai') bg-green-100 text-green-800 
                            @else bg-gray-200 text-gray-600 @endif">
                            @if($trx->status === 'pending') ⏳ 
                            @elseif($trx->status === 'dikirim') 🚚 
                            @elseif($trx->status === 'selesai') ✅ 
                            @else 📄 @endif
                            {{ ucfirst($trx->status) }}
                        </span>
                    </p>

                    {{-- Tombol Mainkan Game --}}
                    @foreach($trx->items as $item)
                        @if($item->produk->game_link)
                            <div class="mt-3">
                                <a href="{{ $item->produk->game_link }}" target="_blank"
                                   class="inline-flex items-center bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                                    🎮 Mainkan {{ $item->produk->nama }}
                                </a>
                            </div>
                        @endif
                    @endforeach
                </div>

                {{-- Tombol aksi --}}
                <div class="flex flex-col md:flex-row md:gap-3 mt-4 md:mt-0">
                    {{-- Lihat Struk --}}
                    <a href="{{ route('user.struk', $trx->id) }}"
                       class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition mb-2 md:mb-0">
                        📄 Lihat Struk
                    </a>

                    {{-- Terima barang (status dikirim) --}}
                    @if ($trx->status === 'dikirim')
                        <form method="POST" action="{{ route('user.transactions.selesai', $trx->id) }}">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                                ✔ Terima
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="text-center mt-20">
            <p class="text-gray-500 text-lg">🚫 Belum ada transaksi yang tercatat.</p>
        </div>
    @endforelse
</div>
@endsection
