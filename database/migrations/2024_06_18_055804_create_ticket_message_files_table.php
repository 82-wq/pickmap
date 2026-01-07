<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketMessageFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ticket_message_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_message_id')->references('id')->on('ticket_messages')->onDelete('cascade');
            $table->string('url',191)->nullable();
            $table->string('size',10)->nullable();
            $table->enum('type',\App\Constants\TicketConstant::TicketMessageFileTypes)->nullable();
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
        Schema::dropIfExists('ticket_message_files');
    }
}
