<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('wali_kelas', function (Blueprint $table) {

            $table->id();

            $table->foreignId('id_user')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('id_kelas')
                ->constrained(
                    'kelas',
                    'id_kelas'
                )
                ->cascadeOnDelete();

            $table->year('tahun_ajaran');

            $table->timestamps();

        });

    }

    public function down(): void
    {
        Schema::dropIfExists('wali_kelas');
    }
};
