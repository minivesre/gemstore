@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-4">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- Manajemen Pengguna --}}
        <a href="{{ route('admin.users.index') }}"
           class="block bg-indigo-100 hover:bg-indigo-200 transition p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-2">Manajemen Pengguna</h2>
            <p class="text-gray-700 text-sm">Kelola daftar pengguna seperti menambah, mengedit, atau menghapus akun.</p>
        </a>

        {{-- Produk --}}
        <a href="{{ route('admin.produk.index') }}"
           class="block bg-yellow-100 hover:bg-yellow-200 transition p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-2">Produk</h2>
            <p class="text-gray-700 text-sm">Kelola daftar game dan stock produk yang tersedia di toko.</p>
        </a>

        {{-- Kategori --}}
        <a href="{{ route('admin.kategori.index') }}"
           class="block bg-pink-100 hover:bg-pink-200 transition p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-2">Kategori</h2>
            <p class="text-gray-700 text-sm">Atur kategori game untuk kemudahan pencarian dan pengelompokan.</p>
        </a>

        {{-- Konfirmasi Transaksi --}}
        <a href="{{ route('admin.transactions.index') }}"
           class="block bg-blue-100 hover:bg-blue-200 transition p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-2">Transaksi</h2>
            <p class="text-gray-700 text-sm">Kelola pembayaran, bukti transfer, dan konfirmasi pesanan.</p>
        </a>

    </div>
</div>

{{-- SweetAlert Welcome --}}
<script>
    Swal.fire({
        title: 'Selamat datang, Admin!',
        text: 'Anda berhasil masuk ke dashboard.',
        icon: 'success',
        confirmButtonText: 'Lanjutkan'
    });
</script>
@endsection
