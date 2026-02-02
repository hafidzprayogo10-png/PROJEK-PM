<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    //
    protected $guarded = [];

    public function Penjualan()
    {
        return $this->belongTo(Penjualan::class);
    }
    public function Produk()
    {
        return $this->belongTo(Produk::class);
    }   
}
