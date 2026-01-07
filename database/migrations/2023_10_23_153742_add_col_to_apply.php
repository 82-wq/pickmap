<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColToApply extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('applies', function (Blueprint $table) {
            $table->dateTime('last_health_date')->default(null)->after('last_review_date_user_id');
            $table->bigInteger('last_health_date_user_id')->default(null)->after('last_health_date');
            $table->enum('case_status',['active','inactive'])->default('active')->after('last_health_date_user_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('applies', function (Blueprint $table) {
            $table->dropColumn('last_health_date');
            $table->dropColumn('last_health_date_user_id');
            $table->dropColumn('case_status');
        });
    }
}
