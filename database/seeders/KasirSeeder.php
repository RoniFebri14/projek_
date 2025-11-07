<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KasirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kasirs')->insert([
            'username' => 'Roni',
            'password' => bcrypt('12345678'),
            'nama_kasir' => 'Roni Kasir',  // Menambahkan nama kasir
        ]);
    }
}
