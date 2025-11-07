@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-store"></i>
            </span> Produk
        </h3>
    </div>

    <div class="card-header mb-3">
        @if (session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif

        <a class="btn btn-primary" href="{{ route('produk.create') }}">Tambah Produk</a>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Daftar Produk</h4>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Ukuran</th>
                            <th>Warna</th>
                            <th>Stok</th>
                            <th>Diskon</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produk as $p)
                        <tr>
                            <td>{{ $p->id_produk }}</td>
                            <td>{{ $p->Nama_produk }}</td>
                            <td>{{ $p->ukuran }}</td>
                            <td>{{ $p->warna }}</td>
                            <td>{{ $p->stok }}</td>
                            <td>{{ $p->diskon }}%</td>
                            <td>
                                <a class="btn btn-warning btn-sm" href="{{ route('produk.edit', $p->id_produk) }}">Edit</a>
                                <form action="{{ route('produk.destroy', $p->id_produk) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus produk ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
