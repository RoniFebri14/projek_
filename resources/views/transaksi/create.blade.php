@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-plus"></i>
            </span> Tambah Transaksi
        </h3>
    </div>

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-body">
                <div class="form-group">
                    <label for="tanggal_transaksi">Tanggal Transaksi</label>
                    <input type="date" name="tanggal_transaksi" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="id_pelanggan">Pelanggan</label>
                    <select name="id_pelanggan" class="form-control" required>
                        @foreach($pelanggan as $item)
                        <option value="{{ $item->id_pelanggan }}">{{ $item->nama_pelanggan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_kasir">Kasir</label>
                    <select name="id_kasir" class="form-control" required>
                        @foreach($kasir as $item)
                        <option value="{{ $item->id_kasir }}">{{ $item->nama_kasir }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="total_harga">Total Harga</label>
                    <input type
