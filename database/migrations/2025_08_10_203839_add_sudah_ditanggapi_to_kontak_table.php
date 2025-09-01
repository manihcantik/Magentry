<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom sudah_ditanggapi ke tabel kontak
     */
    public function up()
    {
        Schema::table('kontak', function (Blueprint $table) {
            // Tambahkan kolom sudah_ditanggapi, default: false (0)
            $table->boolean('sudah_ditanggapi')->default(false)->after('pesan');
        });
    }

    /**
     * Hapus kolom sudah_ditanggapi jika rollback
     */
    public function down()
    {
        Schema::table('kontak', function (Blueprint $table) {
            $table->dropColumn('sudah_ditanggapi');
        });
    }
};