@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Produk</h3>

    <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategori as $kategoriItem)
                    <option value="{{ $kategoriItem->id }}">{{ $kategoriItem->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control bg-white text-dark" 
                   value="{{ old('stock') }}" required min="0">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <!-- ⭐ FIELD BARU: LINK GAME -->
        <div class="mb-3">
            <label>Link Game</label>
            <input type="text" name="game_link" class="form-control">
        </div>
        <!-- ⭐ END -->

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
