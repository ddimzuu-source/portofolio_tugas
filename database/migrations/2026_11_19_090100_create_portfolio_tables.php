<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_data_pribadi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email');
            $table->string('github');
            $table->string('instagram');
            $table->string('kampus');
            $table->year('angkatan');
            $table->timestamps();
        });

        Schema::create('tbl_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah');
            $table->year('tahun_masuk');
            $table->year('tahun_keluar')->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_skill', function (Blueprint $table) {
            $table->id();
            $table->string('nama_skill');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_data_pribadi');
        Schema::dropIfExists('tbl_pendidikan');
        Schema::dropIfExists('tbl_skill');
    }
};