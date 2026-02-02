<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('penjualan')->insert([
            'TanggalPenjualan' => '2026-01-15',
            'TotalHarga' => 15000,
            'PelangganId' => 1
        ]);
    }
}
