@extends('layouts.master')
@section('content')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Tambah Data Pelanggan
        </h3>
    </div>

    <form action="{{ route('pelanggan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Pelanggan</label>
            <input type="text" class="form-control" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <input type="text" class="form-control" name="alamat" value="{{ old('alamat') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">No Telepon</label>
            <input type="text" class="form-control" name="no_telp">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="{{ old('email') }}">
        </div>

        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-warning" href="{{ route('pelanggan.index') }}">Kembali</a>
    </form>
</div>

@endsection
