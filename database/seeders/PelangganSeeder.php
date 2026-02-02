<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan; 

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        Pelanggan::create([ 
            'NamaPelanggan' => 'Joko',
            'Alamat' => 'Jl. Merdeka No. 1',
            'NoTelepon' => '08123456789'
        ]);
    }
}
