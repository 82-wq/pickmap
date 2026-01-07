<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('compasses', function (Blueprint $table) {
            $table->id();
            //creator
            $table->foreignId('user_id')->constrained('users');
            // check for all visa or selected visa
            $table->foreignId('visa_id')->nullable();
            // title of story
            $table->string('title');
            //content of story
            $table->text('content');
            // file path // main file path
            $table->string('file');
            // cover image path file
            $table->string('cover');
            //if link to other url
            $table->string('url');
            // sort position in list
            $table->integer('sort');
            // choose type of story
            $table->enum('type',\App\Constants\CompassConstant::TYPES);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compasses');
    }
};
