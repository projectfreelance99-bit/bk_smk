<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_whatsapp', function (Blueprint $table) {
            $table->id('id_template');
            $table->foreignId('id_guru_bk')->constrained('users')->cascadeOnDelete();
            $table->string('nama_template', 100);
            $table->text('isi_pesan');
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->unique(['id_guru_bk', 'nama_template']);
            $table->index(['id_guru_bk', 'is_default']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_whatsapp');
    }
};
