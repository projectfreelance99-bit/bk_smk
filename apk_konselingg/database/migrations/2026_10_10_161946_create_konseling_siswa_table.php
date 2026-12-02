<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('konseling_siswa', function (Blueprint $table) {

            $table->id('id_konseling');

            $table->foreignId('id_siswa')
                ->constrained(
                    'siswa',
                    'id_siswa'
                )
                ->cascadeOnDelete();

            $table->foreignId('id_kategori')
                ->constrained(
                    'kategori_konseling'
                )
                ->cascadeOnDelete();

            $table->foreignId('id_guru_bk')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->text('permasalahan');

            $table->text('hasil_konseling')
                ->nullable();

            $table->enum('status_kasus', [
                'baru',
                'proses',
                'monitoring',
                'selesai',
            ])
                ->default('baru');

            $table->timestamps();

        });

    }

    public function down(): void
    {
        Schema::dropIfExists('konseling_siswa');
    }
};
