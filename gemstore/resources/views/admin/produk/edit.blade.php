@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Produk</h3>

    <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama" class="form-control" value="{{ $produk->nama }}" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                @foreach ($kategori as $item)
                    <option value="{{ $item->id }}" {{ $produk->kategori_id == $item->id ? 'selected' : '' }}>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}" required>
        </div>

     <div class="mb-3">
    <label for="stock" class="form-label">Stock Produk</label>
    <input type="number" name="stock" class="form-control" id="stock" value="{{ $produk->stock }}" required min="0">
</div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ $produk->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label>Foto</label><br>
            @if ($produk->foto)
                <img src="{{ asset('storage/' . $produk->foto) }}" width="100" class="mb-2"><br>
            @endif
            <input type="file" name="foto" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Game Link</label>
            <input type="text" name="game_link" value="{{ $produk->game_link }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
