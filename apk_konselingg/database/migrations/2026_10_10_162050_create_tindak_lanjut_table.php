<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('tindak_lanjut', function (Blueprint $table) {

            $table->id('id_tindak_lanjut');

            $table->foreignId('id_konseling')
                ->constrained(
                    'konseling_siswa',
                    'id_konseling'
                )
                ->cascadeOnDelete();

            $table->foreignId('id_petugas')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('tanggal_monitoring');

            $table->text('tindakan');

            $table->text('hasil_monitoring')
                ->nullable();

            $table->enum('status', [
                'proses',
                'selesai',
            ])
                ->default('proses');

            $table->timestamps();

        });

    }

    public function down(): void
    {
        Schema::dropIfExists('tindak_lanjut');
    }
};
