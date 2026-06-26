<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    DB::table('tables')->insert([
        ['nama' => 'Meja 1', 'kapasitas' => 2, 'status' => 'tersedia'],
        ['nama' => 'Meja 2', 'kapasitas' => 4, 'status' => 'tersedia'],
        ['nama' => 'Meja 3', 'kapasitas' => 4, 'status' => 'tersedia'],
        ['nama' => 'Meja 4', 'kapasitas' => 6, 'status' => 'tersedia'],
        ['nama' => 'Meja 5', 'kapasitas' => 8, 'status' => 'tersedia'],
    ]);
}
}
