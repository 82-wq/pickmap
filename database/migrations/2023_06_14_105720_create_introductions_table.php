<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIntroductionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('introductions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apply_id')->nullable()->index('apply_id');
            $table->foreignId('user_id')->index('user_id');
            $table->foreignId('visa_id');
            $table->string('referred_visa_name', 127)->nullable();
            $table->unsignedInteger('rewarded_visas_id')->nullable();
            $table->string('full_name', 20)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('description', 500)->nullable();
            $table->integer('price')->nullable();
            $table->enum('status', ['notAccepted', 'commission', 'noAction', 'ProcessingInTheReferralUnit', 'ReferralToSpecializedUnit'])->default('noAction')->index('status');
            $table->string('note', 500)->nullable();
            $table->string('final_result', 500)->nullable();
            $table->enum('paid_status', ['pending', 'paid', 'cancelled', 'ReferralToFinanceTeam'])->nullable();
            $table->foreignId('introduction_reward_id')->nullable();
            $table->foreignId('discount_code_id')->nullable();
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
        Schema::dropIfExists('introductions');
    }
};
