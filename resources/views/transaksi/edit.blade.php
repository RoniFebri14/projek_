@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-pencil"></i>
            </span> Edit Transaksi
        </h3>
    </div>

    <form action="{{ route('transaksi.update', $transaksi->id_transaksi) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card">
            <div class="card-body">
                <div class="form-group">
                    <label for="tanggal_transaksi">Tanggal Transaksi</label>
                    <input type="date" name="tanggal_transaksi" class="form-control" value="{{ $transaksi->tanggal_transaksi }}" required>
                </div>
                <div class="form-group">
                    <label for="id_pelanggan">Pelanggan</label>
                    <select name="id_pelanggan" class="form-control" required>
                        @foreach($pelanggan as $item)
                        <option value="{{ $item->id_pelanggan }}" {{ $item->id_pelanggan == $transaksi->id_pelanggan ? 'selected' : '' }}>
                            {{ $item->nama_pelanggan }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_kasir">Kasir</label>
                    <select name="id_kasir" class="form-control" required>
                        @foreach($kasir as $item)
                        <option value="{{ $item->id_kasir }}" {{ $item->id_kasir == $transaksi->id_kasir ? 'selected' : '' }}>
                            {{ $item->nama_kasir }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="total_harga">Total Harga</label>
                    <input type="number" name="total_harga" class="form-control" value="{{ $transaksi->total_harga }}" required>
                </div>
                <div class="form-group mt-3">
                    <button type="submit" class="btn btn-success">Update Transaksi</button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-danger">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
