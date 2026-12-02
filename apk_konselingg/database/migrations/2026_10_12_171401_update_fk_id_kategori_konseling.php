<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('konseling_siswa', function (Blueprint $table) {

            $table->dropForeign([
                'id_kategori',
            ]);

            $table->foreign('id_kategori')
                ->references('id')
                ->on('jenis_pelanggaran')
                ->cascadeOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
