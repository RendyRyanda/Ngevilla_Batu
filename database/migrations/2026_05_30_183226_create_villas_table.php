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
Schema::create('villas', function (Blueprint $table) {

    $table->id();

    $table->string('nama_villa');
    $table->string('lokasi');

    $table->decimal('harga_per_malam', 15, 2);

    $table->integer('jumlah_kamar');
    $table->integer('jumlah_kamar_mandi');

    $table->integer('kapasitas');
    $table->integer('kapasitas_mobil')->default(0);

    $table->boolean('wifi')->default(true);
    $table->boolean('private_pool')->default(false);

    $table->decimal('rating', 2, 1)->default(5.0);

    $table->string('gambar_utama')->nullable();

    $table->string('gambar_1')->nullable();
    $table->string('gambar_2')->nullable();
    $table->string('gambar_3')->nullable();
    $table->string('gambar_4')->nullable();
    $table->string('gambar_5')->nullable();
    $table->string('gambar_6')->nullable();

    $table->longText('deskripsi')->nullable();

    $table->enum('status', [
        'aktif',
        'nonaktif'
    ])->default('aktif');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('villas');
    }
};
