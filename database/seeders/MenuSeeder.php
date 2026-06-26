<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('menus')->insert([
            ['nama' => 'Nasi Goreng', 'deskripsi' => 'Nasi goreng spesial', 'harga' => 35000, 'kategori' => 'makanan'],
            ['nama' => 'Mie Ayam', 'deskripsi' => 'Mie ayam bakso', 'harga' => 30000, 'kategori' => 'makanan'],
            ['nama' => 'Soto Ayam', 'deskripsi' => 'Soto ayam kuah bening', 'harga' => 28000, 'kategori' => 'makanan'],
            ['nama' => 'Es Teh', 'deskripsi' => 'Es teh manis', 'harga' => 8000, 'kategori' => 'minuman'],
            ['nama' => 'Jus Alpukat', 'deskripsi' => 'Jus alpukat segar', 'harga' => 20000, 'kategori' => 'minuman'],
            ['nama' => 'Es Krim', 'deskripsi' => 'Es krim vanilla', 'harga' => 25000, 'kategori' => 'dessert'],
        ]);
    }
}
