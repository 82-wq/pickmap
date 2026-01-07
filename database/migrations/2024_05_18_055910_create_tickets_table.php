<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->integer('apply_id')->nullable();
            $table->string('subject',191)->nullable();
            $table->string('ticket_number',50)->nullable();
            $table->enum('department',\App\Constants\TicketConstant::Departments)->default(\App\Constants\TicketConstant::Department_Executive)->nullable();
            $table->enum('priority',\App\Constants\TicketConstant::Priorities)->default(\App\Constants\TicketConstant::Priority_Low)->nullable();
            $table->enum('status',\App\Constants\TicketConstant::Status)->default(\App\Constants\TicketConstant::Status_Waiting)->nullable();
            $table->tinyInteger('client_can_send_file')->default(0)->nullable();
            $table->foreignId('apply_time_label_id_start_ticket')->nullable();
            $table->foreignId('apply_time_label_id_end_ticket')->nullable();
            $table->foreignId('apply_time_operator_id_start_ticket')->nullable();
            $table->foreignId('apply_time_operator_id_end_ticket')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tickets');
    }
}
