@extends('layouts.admin')

@section('content')
<div class="container mx-auto mt-10 px-4">
    <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">📋 Daftar Transaksi Pengguna</h1>

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100 text-gray-700 text-sm">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold">Invoice</th>
                    <th class="px-6 py-3 text-left font-semibold">Pengguna</th>
                    <th class="px-6 py-3 text-left font-semibold">Telepon</th>
                    <th class="px-6 py-3 text-left font-semibold">Alamat</th>
                    <th class="px-6 py-3 text-left font-semibold">Metode Bayar</th>
                    <th class="px-6 py-3 text-left font-semibold">Total</th>
                    <th class="px-6 py-3 text-left font-semibold">Status</th>
                    <th class="px-6 py-3 text-left font-semibold">Produk</th>
                    <th class="px-6 py-3 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200 text-sm">
                @forelse ($transactions as $trx)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-900">#{{ $trx->id }}</td>
                        <td class="px-6 py-4">{{ $trx->user->name }}</td>
                        <td class="px-6 py-4">{{ $trx->telepon ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $trx->alamat ?? '-' }}</td>
                        <td class="px-6 py-4 capitalize">{{ $trx->metode_bayar ?? '-' }}</td>
                        <td class="px-6 py-4">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold
                                @if($trx->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($trx->status === 'dikirim') bg-blue-100 text-blue-800
                                @elseif($trx->status === 'selesai') bg-green-100 text-green-800
                                @endif
                            ">
                                {{ strtoupper($trx->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($trx->items as $item)
                                    <li>
                                        {{ $item->produk->nama }} x {{ $item->jumlah }} - 
                                        Rp {{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="px-6 py-4">
                            @if ($trx->status === 'pending')
                                <form method="POST" action="{{ route('admin.transactions.konfirmasi', $trx->id) }}">
                                    @csrf
                                    <button type="submit"
                                        class="inline-block bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-4 py-2 rounded transition">
                                        ✅ Konfirmasi
                                    </button>
                                </form>
                            @elseif ($trx->status === 'selesai')
                                <span class="inline-block bg-green-100 text-green-700 text-xs font-semibold px-4 py-2 rounded-full">
                                    ✅ Sukses
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                            🚫 Belum ada transaksi masuk saat ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
