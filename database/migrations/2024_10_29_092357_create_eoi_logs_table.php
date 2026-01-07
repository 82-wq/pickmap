<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEoiLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('eoi_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eoi_id')->comment('اتصال به جدول eoi');
            $table->foreignId('operator_id')->comment('شناسه اپراتور ایجاد کننه');
            $table->date('last_update')->comment('آخرین آپدیت')->nullable();
            $table->enum('status', \App\Constants\EOIConstant::EOI_STATUS)->comment('وضعیت EOI')->nullable();
            $table->enum('invitation_status', \App\Constants\EOIConstant::FinalInvitationResultKey)->comment('وضیت دعوت نامه')->nullable();
            $table->string('eoi_file',191)->nullable();
            $table->string('eoi_point_file',191)->nullable();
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
        Schema::dropIfExists('eoi_logs');
    }
}
