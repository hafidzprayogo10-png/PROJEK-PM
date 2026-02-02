<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Penjualan;

class Pelanggan extends Model
{
    protected $guarded = [];

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'PelangganID');
    }
}
