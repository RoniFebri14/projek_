@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-store"></i>
            </span> Edit Produk
        </h3>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" class="form-control" name="Nama_produk" value="{{ old('Nama_produk', $produk->Nama_produk) }}">
                    @error('Nama_produk')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ukuran</label>
                    <input type="text" class="form-control" name="ukuran" value="{{ old('ukuran', $produk->ukuran) }}">
                    @error('ukuran')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Warna</label>
                    <input type="text" class="form-control" name="warna" value="{{ old('warna', $produk->warna) }}">
                    @error('warna')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" class="form-control" name="stok" value="{{ old('stok', $produk->stok) }}">
                    @error('stok')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Diskon (%)</label>
                    <input type="number" class="form-control" name="diskon" value="{{ old('diskon', $produk->diskon) }}">
                    @error('diskon')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn btn-warning" href="{{ route('produk.index') }}">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
