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
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->year('tahun_genbi');
            $table->string('nama');
            $table->string('nim', 30)->unique();
            $table->string('perguruan_tinggi');
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->string('program_studi');
            $table->decimal('ipk', 3, 2);
            $table->unsignedInteger('toefl');
            $table->unsignedInteger('semester');
            $table->unsignedInteger('jumlah_sks');
            $table->string('pertama_kali_menerima');
            $table->unsignedInteger('sudah_berapa_kali_menerima');
            $table->string('jenis_beasiswa', 100);
            $table->decimal('nominal_per_bulan', 12, 2);
            $table->decimal('nominal_per_semester', 12, 2);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index('tahun_genbi');
            $table->index('perguruan_tinggi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
