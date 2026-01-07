<?php

use App\Constants\ApplyGroupConstant;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplyGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_group', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apply_id');
            $table->foreignId('group_id');
            $table->enum('status', ApplyGroupConstant::Status)->default(ApplyGroupConstant::Status_Open);
            $table->string('reject_note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apply_group');
    }
}
