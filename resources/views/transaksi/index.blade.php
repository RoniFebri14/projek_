@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-table-large"></i>
            </span> Transaksi
        </h3>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">Tambah Transaksi</a>
    </div>

    <div class="row">
        <div class="col-12 grid-margin">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Daftar Transaksi</h4>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Tanggal Transaksi</th>
                                <th>Pelanggan</th>
                                <th>Kasir</th>
                                <th>Total Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi as $item)
                            <tr>
                                <td>{{ $item->id_transaksi }}</td>
                                <td>{{ $item->tanggal_transaksi }}</td>
                                <td>{{ $item->pelanggan->nama_pelanggan }}</td>
                                <td>{{ $item->kasir->nama_kasir }}</td>
                                <td>{{ number_format($item->total_harga, 2) }}</td>
                                <td>
                                    <a href="{{ route('transaksi.edit', $item->id_transaksi) }}" class="btn btn-warning">Edit</a>
                                    <form action="{{ route('transaksi.destroy', $item->id_transaksi) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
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
</div>
@endsection
