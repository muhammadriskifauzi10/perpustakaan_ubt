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
        Schema::create('peminjamandetails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('no_identitas');
            $table->foreignId('buku_id');
            $table->string('tanggal_pinjam')->nullable();
            $table->string('tanggal_kembali')->nullable();
            $table->string('tanggal_pengembalian_buku')->nullable();
            $table->string('denda')->default(0)->nullable();
            $table->string('total_bayar')->defaul(0)->nullable();
            $table->integer('terlambat')->default(0);
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamandetails');
    }
};
