<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_restorans', function (Blueprint $table) {
            $table->id();
            $table->string('gambar')->nullable();
            $table->string('nama_menu');
            $table->string('kategori');
            $table->integer('harga');
            $table->text('deskripsi');
            $table->string('level_pedas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_restorans');
    }
};