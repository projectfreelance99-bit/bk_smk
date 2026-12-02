<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE pelanggaran_siswa MODIFY status_notifikasi VARCHAR(30) NULL DEFAULT 'immediate'");
        DB::statement('ALTER TABLE pelanggaran_siswa MODIFY jadwal_kirim DATETIME NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE pelanggaran_siswa MODIFY status_notifikasi VARCHAR(30) NULL');
        DB::statement('ALTER TABLE pelanggaran_siswa MODIFY jadwal_kirim DATETIME NULL');
    }
};
