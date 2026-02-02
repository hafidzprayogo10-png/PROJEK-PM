<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('detailpenjualans', function (Blueprint $table) {
    $table->id('DetailPenjualanID');
    $table->unsignedBigInteger('PenjualanID');
    $table->unsignedBigInteger('ProdukID');
    $table->integer('Jumlah');
    $table->decimal('Harga', 10, 2);
    $table->foreign('PenjualanID')
          ->references('PenjualanID')
          ->on('penjualan')
          ->onDelete('cascade');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detailpenjualan');
    }
};
