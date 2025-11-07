@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-account-edit"></i>
            </span> Edit Data Kasir
        </h3>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('kasir.update', $kasir->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Kasir</label>
                    <input type="text" class="form-control" name="nama_kasir" value="{{ old('nama_kasir', $kasir->nama_kasir) }}" />
                    @error('nama_kasir')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" value="{{ old('username', $kasir->username) }}" />
                    @error('username')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password <small class="text-muted">(kosongkan jika tidak ingin mengganti)</small></label>
                    <input type="password" class="form-control" name="password" />
                    @error('password')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                <a class="btn btn-warning" href="{{ route('kasir.index') }}">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
