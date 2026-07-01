<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teknisi', function (Blueprint $table) {
            $table->id();
            $table->integer("users_id");
            $table->string('nama');
            $table->enum('job', ["Software", "Jaringan"]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teknisi');
    }
};
