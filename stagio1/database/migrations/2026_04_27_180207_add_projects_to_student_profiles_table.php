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
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->text('projects')->nullable()->after('cv_file');
        });
    }

    public function down()
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn('projects');
        });
    }
};
