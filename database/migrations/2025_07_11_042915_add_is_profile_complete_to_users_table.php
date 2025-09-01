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
    if (!Schema::hasColumn('users', 'is_profile_complete')) {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_profile_complete')->default(false);
        });
    }
}

public function down()
{
    if (Schema::hasColumn('users', 'is_profile_complete')) {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_profile_complete');
        });
    }
}


};
