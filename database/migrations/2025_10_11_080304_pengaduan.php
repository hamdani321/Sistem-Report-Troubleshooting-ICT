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
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->integer("user_id");
            $table->integer("teknisi_id");
            $table->string('subjek');
            $table->string('kategori');
            $table->integer('nomor_urut');
            $table->string("keterangan");
            $table->enum("prioritas", ["High", "Medium", "Low"]);
            $table->enum("status", ['Request', "Waiting", "Proses", "Done"]);
            $table->string('keterangan_teknisi', 255);
            $table->string("foto", 255);
            $table->string('kode_pengaduan');
            $table->timeStamp("tanggal_selesai");
            $table->text('ulasan');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
