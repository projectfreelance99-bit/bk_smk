<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('konseling_siswa', 'id_user_bk')) {
            Schema::table('konseling_siswa', function (Blueprint $table) {
                $table->unsignedBigInteger('id_user_bk')->nullable()->after('id_siswa');

                $table->foreign('id_user_bk')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('konseling_siswa', 'id_user_bk')) {
            Schema::table('konseling_siswa', function (Blueprint $table) {
                $table->dropForeign(['id_user_bk']);
                $table->dropColumn('id_user_bk');
            });
        }
    }
};
