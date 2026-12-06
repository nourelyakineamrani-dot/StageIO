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
        Schema::table('internship_offers', function (Blueprint $table) {
            $table->integer('seats')->default(1)->after('status');
            $table->integer('remaining_seats')->default(1)->after('seats');
        });
    }

    public function down()
    {
        Schema::table('internship_offers', function (Blueprint $table) {
            $table->dropColumn(['seats', 'remaining_seats']);
        });
    }
};
