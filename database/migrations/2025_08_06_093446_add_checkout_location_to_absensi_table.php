<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('absensi', function ($table) {
        $table->decimal('latitude_keluar', 10, 6)->nullable();
        $table->decimal('longitude_keluar', 11, 6)->nullable();
    });
}

public function down()
{
    Schema::table('absensi', function ($table) {
        $table->dropColumn(['latitude_keluar', 'longitude_keluar']);
    });
}
};
