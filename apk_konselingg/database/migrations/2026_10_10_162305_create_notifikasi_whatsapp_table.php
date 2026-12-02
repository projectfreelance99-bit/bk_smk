<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('notifikasi_whatsapp', function (Blueprint $table) {

            $table->id('id_notifikasi');

            $table->foreignId('id_pelanggaran')
                ->constrained(
                    'pelanggaran_siswa',
                    'id_pelanggaran'
                )
                ->cascadeOnDelete();

            $table->foreignId('id_pengirim')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('nomor_tujuan');

            $table->text('pesan');

            $table->dateTime('waktu_kirim')
                ->nullable();

            $table->enum('status', [
                'pending',
                'terkirim',
                'gagal',
            ])
                ->default('pending');

            $table->timestamps();

        });

    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi_whatsapp');
    }
};
