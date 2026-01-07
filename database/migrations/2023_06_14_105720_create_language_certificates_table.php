<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLanguageCertificatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('language_certificates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('user_id')->index('user_id');
            $table->enum('type', \App\Constants\LanguageCertificateConstant::CERTIFICATES)->nullable();
            $table->string('exam_reference_number', 30)->nullable();
            $table->float('overall', 10, 0)->nullable();
            $table->float('reading', 10, 0)->nullable();
            $table->float('writing', 10, 0)->nullable();
            $table->float('listening', 10, 0)->nullable();
            $table->float('speaking', 10, 0)->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected']);
            $table->string('reject_note', 1024)->nullable();
            $table->timestamp('get_certificate_at')->nullable();
            $table->timestamp('certificate_expired_at')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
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
        Schema::dropIfExists('language_certificates');
    }
};
