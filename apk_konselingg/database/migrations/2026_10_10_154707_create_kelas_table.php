<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('kelas', function (Blueprint $table) {

            $table->id('id_kelas');

            $table->enum('tingkat', [
                'X',
                'XI',
                'XII',
            ]);

            // A,B,C
            $table->string('nama_kelas');

            // RPL,TKJ,AKL
            $table->string('jurusan');

            $table->timestamps();

        });

    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
