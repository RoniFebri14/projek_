@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Dashboard
        </h3>
    </div>

    <div class="card-header mb-3">
        @if (session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif

        <a class="btn btn-primary" href="{{ route('kasir.create') }}">Tambah Data Kasir</a>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Kasir</h4>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Kasir</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kasir as $k)
                        <tr>
                            <td>{{ $k->id }}</td>
                            <td>
                                @if(isset($k->avatar))
                                    <img src="{{ asset($k->avatar) }}" class="me-2 img-sm rounded-circle" alt="avatar">
                                @endif
                                {{ $k->nama_kasir }}
                            </td>
                            <td>{{ $k->username }}</td>

                            {{-- Jangan tampilkan password asli. Tampilkan mask --}}
                            <td>{{ str_repeat('•', 8) }}</td>

                            <td>
                                <a class="btn btn-warning btn-sm" href="{{ route('kasir.edit', $k->id) }}">Edit</a>

                                <form action="{{ route('kasir.destroy', $k->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus data ini ?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data kasir.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
