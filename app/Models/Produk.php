<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // Tentukan nama tabel
    protected $table = 'produk';

    // Tentukan kolom primary key
    protected $primaryKey = 'id_produk'; // Menentukan kolom primary key yang benar

    // Menambahkan kolom yang dapat diisi secara massal
    protected $fillable = [
        'Nama_produk',  // Kolom Nama Produk
        'ukuran',       // Kolom Ukuran
        'warna',        // Kolom Warna
        'stok',         // Kolom Stok
        'diskon',       // Kolom Diskon
    ];
}
