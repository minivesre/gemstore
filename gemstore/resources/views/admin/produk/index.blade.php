@extends('layouts.admin')

@section('content')
{{-- SweetAlert2 --}}
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container py-5">
    {{-- Header --}}
    <div class="mb-4 p-4 rounded shadow-sm" style="background-color: #14532d;">
        <h2 class="fw-bold text-white mb-1">🛒 Daftar Produk</h2>
        <p class="text-white mb-0">Kelola produk yang tersedia. Anda bisa menambahkan, mengedit, atau menghapus produk.</p>
    </div>

    {{-- Tombol aksi --}}
    <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn fw-semibold" style="background-color: #facc15; color: black;">
            ← Kembali ke Dashboard
        </a>

        <a href="{{ route('admin.produk.create') }}" class="btn btn-success fw-semibold">
            + Tambah Produk
        </a>
    </div>

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    @endif

    {{-- Notifikasi error --}}
    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#d33',
            });
        </script>
    @endif

    {{-- Tabel Produk --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="text-white" style="background-color: #14532d;">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stock</th>
                            <th style="width: 15%;">Gambar</th>
                            <th style="width: 15%;">Game Link</th> {{-- Tambahan kolom --}}
                            <th style="width: 20%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produk as $index => $produk)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $produk->nama }}</td>
                                <td>{{ $produk->kategori->nama ?? '-' }}</td>
                                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                <td>
                                    @if ($produk->stock > 0)
                                        <span class="badge bg-success">{{ $produk->stock }}</span>
                                    @else
                                        <span class="badge bg-danger">Habis</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($produk->foto)
                                        <img src="{{ asset('storage/' . $produk->foto) }}"
                                             alt="{{ $produk->nama }}"
                                             class="img-fluid rounded shadow-sm border"
                                             width="100">
                                    @else
                                        <span class="text-muted fst-italic">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td>
                                    @if($produk->game_link)
                                        <a href="{{ $produk->game_link }}" target="_blank" 
                                           class="btn btn-success btn-sm">Buka Game</a>
                                    @else
                                        <span class="text-muted fst-italic">Tidak ada link</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.produk.edit', $produk->id) }}"
                                       class="btn btn-sm btn-success me-2">
                                       ✏️ Edit
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form id="delete-form-{{ $produk->id }}"
                                          action="{{ route('admin.produk.destroy', $produk->id) }}"
                                          method="POST"
                                          class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="btn btn-sm btn-danger"
                                                onclick="confirmDelete({{ $produk->id }}, {{ $produk->stock }})">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-box-seam" style="font-size: 1.5rem;"></i><br>
                                    Belum ada produk ditambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Konfirmasi Hapus --}}
<script>
    function confirmDelete(id, stock) {
        if (stock > 0) {
            Swal.fire({
                icon: 'error',
                title: 'Tidak Bisa Dihapus!',
                text: 'Produk masih memiliki stock (' + stock + '). Hapus stock terlebih dahulu.',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data produk akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection
