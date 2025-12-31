<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_pesan', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('no_hp_tujuan');
            $table->text('isi_pesan');
            $table->boolean('status')->default(false);
            $table->string('kode_pesan');
            $table->string('no_rekening');
            $table->string('nama_nasabah');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_pesan');
    }
};
