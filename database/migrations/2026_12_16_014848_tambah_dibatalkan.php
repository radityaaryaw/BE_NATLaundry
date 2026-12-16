<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE pesanan MODIFY status_pesanan ENUM('Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Diproses'");
    }

    public function down(): void
    {
        DB::statement("UPDATE pesanan SET status_pesanan = 'Diproses' WHERE status_pesanan = 'Dibatalkan'");
        DB::statement("ALTER TABLE pesanan MODIFY status_pesanan ENUM('Diproses','Selesai') NOT NULL DEFAULT 'Diproses'");
    }
};
