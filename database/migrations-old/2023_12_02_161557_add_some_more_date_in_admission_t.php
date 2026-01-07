<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSomeMoreDateInAdmissionT extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('admission', function (Blueprint $table) {
            $table->integer('date_of_meeting_final_course')->nullable()->after('contact');
            $table->integer('date_of_visa_lodgement')->nullable()->after('contact');
            $table->integer('date_of_visa_grant')->nullable()->after('contact');
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('admission', function (Blueprint $table) {
            $table->dropColumn('date_of_meeting_final_course');
            $table->dropColumn('date_of_visa_lodgement');
            $table->dropColumn('date_of_visa_grant');
        });
    }
}
