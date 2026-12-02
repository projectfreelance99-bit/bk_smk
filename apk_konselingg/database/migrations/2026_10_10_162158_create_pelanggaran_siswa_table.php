<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('pelanggaran_siswa', function (Blueprint $table) {

            $table->id('id_pelanggaran');

            $table->foreignId('id_siswa')
                ->constrained(
                    'siswa',
                    'id_siswa'
                )
                ->cascadeOnDelete();

            $table->foreignId('id_jenis_pelanggaran')
                ->constrained(
                    'jenis_pelanggaran'
                )
                ->cascadeOnDelete();

            $table->foreignId('id_konseling')
                ->nullable()
                ->constrained(
                    'konseling_siswa',
                    'id_konseling'
                )
                ->nullOnDelete();

            $table->date('tanggal');

            $table->integer('poin');

            $table->text('catatan')
                ->nullable();

            $table->enum('status_notifikasi', [
                'langsung',
                'ditunda',
                'tidak_kirim',
                'sudah_dikirim',
            ])
                ->default('tidak_kirim');

            $table->dateTime('jadwal_kirim')
                ->nullable();

            $table->timestamps();

        });

    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggaran_siswa');
    }
};
