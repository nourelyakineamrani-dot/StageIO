<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->text('rejection_reason')->nullable()->after('status');
            $table->boolean('rejected_by_admin')->default(false)->after('rejection_reason');
            $table->timestamp('rejected_at')->nullable()->after('rejected_by_admin');
        });
    }

    public function down()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['rejection_reason', 'rejected_by_admin', 'rejected_at']);
        });
    }
};
