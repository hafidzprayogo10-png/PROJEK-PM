<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    //
    protected $guarded = [];

    public function Pelanggan()
    {
        return $this->belongTo(Pelanggan::class, 'PelangganID');
    }
    public function DetailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'penjualan', 'PenjualanID');
    }
}
 