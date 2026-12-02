<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('konseling_siswa', function (Blueprint $table) {
            $table->dropColumn('permasalahan');
        });
    }

    public function down()
    {
        Schema::table('konseling_siswa', function (Blueprint $table) {
            $table->text('permasalahan');
        });
    }
};
