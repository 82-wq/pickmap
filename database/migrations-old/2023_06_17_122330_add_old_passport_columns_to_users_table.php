<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOldPassportColumnsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // trello task : https://trello.com/c/ei7FXCYR
        
        Schema::table('users', function (Blueprint $table) {
            $table->tinyInteger('old_passport_is_active')->default(0)->after('passport_expired_at');
            $table->string('old_passport_number',100)->default(null)->charset('utf8mb4')->after('old_passport_is_active');
            $table->unsignedInteger('old_passport_country_id')->default(null)->after('old_passport_number');
            $table->string('old_passport_first_name',255)->charset('utf8mb4')->default(null)->after('old_passport_country_id');
            $table->string('old_passport_last_name',255)->charset('utf8mb4')->default(null)->after('old_passport_first_name');
            $table->timestamp('old_passport_created_at')->default(null)->after('old_passport_last_name');
            $table->timestamp('old_passport_expired_at')->default(null)->after('old_passport_created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('old_passport_is_active');
            $table->dropColumn('old_passport_number');
            $table->dropColumn('old_passport_country_id');
            $table->dropColumn('old_passport_first_name');
            $table->dropColumn('old_passport_last_name');
            $table->dropColumn('old_passport_created_at');
            $table->dropColumn('old_passport_expired_at');
        });
    }
}
