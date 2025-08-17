<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProduksTable extends Migration
{
    public function up()
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id(); // ID produk
            $table->string('nama'); // Nama produk
            $table->integer('harga'); // Harga produk
            $table->integer('stok'); // Stok produk
            $table->string('kategori')->nullable(); // Kategori produk
            $table->timestamps(); // Timestamps untuk created_at dan updated_at
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('produks'); // Menghapus tabel produk jika rollback
    }
}
