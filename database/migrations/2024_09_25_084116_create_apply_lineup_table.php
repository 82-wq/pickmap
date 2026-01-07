<?php

use App\Constants\ApplyLineupConstant;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplyLineupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_lineup', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apply_id');
            $table->foreignId('lineup_id');
            $table->foreignId('user_id')->nullable();
            $table->dateTime('date')->nullable();
            $table->dateTime('done_date')->nullable();
            $table->enum('cronjob', ApplyLineupConstant::CronJobs)->default(ApplyLineupConstant::cronjob_Close);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apply_lineup');
    }
}
