<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            // Primary Key
            $table->id(); // This will create an auto-incrementing `id` bigint primary key

            // Foreign Keys
            $table->unsignedBigInteger('father_id')->nullable();
            $table->unsignedBigInteger('mother_id')->nullable();
            $table->unsignedBigInteger('partner_id')->nullable();
            $table->unsignedInteger('country_id')->nullable();
            $table->unsignedInteger('state_id')->nullable();
            $table->unsignedInteger('city_id')->nullable();

            // User Information
            $table->string('first_name', 191)->nullable();
            $table->string('last_name', 191)->nullable();
            $table->string('en_first_name', 255)->nullable();
            $table->string('en_last_name', 255)->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->dateTime('birth_date')->nullable();
            $table->tinyInteger('is_death')->default(0)->nullable();
            $table->dateTime('death_date')->nullable();
            $table->string('avatar', 191)->nullable();
            $table->string('national_code', 100)->nullable();
            $table->string('passport_number', 100)->nullable();
            $table->timestamp('passport_expired_at')->nullable();
            $table->tinyInteger('old_passport_is_active')->default(0)->nullable();
            $table->string('old_passport_number', 100)->nullable();
            $table->unsignedInteger('old_passport_country_id')->nullable();
            $table->string('old_passport_first_name', 255)->nullable();
            $table->string('old_passport_last_name', 255)->nullable();
            $table->date('old_passport_created_at')->nullable();
            $table->date('old_passport_expired_at')->nullable();
            $table->string('country_code', 10)->nullable();
            $table->string('mobile', 191)->nullable();
            $table->dateTime('mobile_verified_at')->nullable();
            $table->string('mobile_two', 20)->nullable();
            $table->string('email', 191)->nullable();
            $table->string('email_two', 191)->nullable();
            $table->string('api_token', 512)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 191)->nullable();
            $table->string('uph', 255)->nullable();
            $table->enum('relation_state', \App\Constants\UserConstant::RELATION_STATES_KEY)->nullable();
            $table->timestamp('married_at')->nullable();
            $table->dateTime('divorced_at')->nullable();
            $table->string('partner_name', 100)->nullable();
            $table->string('en_partner_name', 255)->nullable();
            $table->string('children_number', 12)->nullable();
            $table->string('children_names', 200)->nullable();
            $table->string('address', 500)->nullable();
            $table->tinyInteger('is_education_force')->default(0)->nullable();
            $table->enum('education_last_certificate', ['dont_have', 'primary_school', 'first_high_school'])->nullable();
            $table->enum('education_status', ['not_send', 'pending', 'accepted', 'more_docs'])->default('not_send')->nullable();
            $table->tinyInteger('is_work_experience_force')->default(0)->nullable();
            $table->enum('work_experience_status', ['not_send', 'pending', 'accepted', 'more_docs'])->default('not_send')->nullable();
            $table->tinyInteger('is_language_certificate_force')->default(0)->nullable();
            $table->enum('language_certificate_status', ['not_send', 'pending', 'accepted', 'more_docs'])->default('not_send')->nullable();
            $table->enum('gap_status', ['not_send', 'pending', 'accepted', 'more_docs'])->default('not_send')->nullable();
            $table->enum('status', ['active', 'suspend', 'fake', 'pending'])->default('active')->nullable();
            $table->enum('auth_status', ['pending', 'edited', 'rejected', 'accepted'])->default('pending')->nullable();
            $table->string('client_note', 1024)->nullable();
            $table->longText('system_note')->nullable();
            $table->text('description')->nullable();
            $table->enum('lang', ['en', 'fa'])->default('fa');
            $table->string('timezone', 190)->default('Asia/Tehran')->nullable();
            $table->string('format_date', 190)->default('Y/m/d')->nullable();
            $table->timestamp('ticket_date')->nullable();
            $table->string('remember_token', 100)->nullable();
            $table->tinyInteger('can_change_theme')->default(0);
            $table->string('theme', 191)->default('horizontal');
            $table->tinyInteger('can_change_theme_details')->default(1);
            $table->longText('theme_details')->nullable();
            $table->string('social_id', 191)->nullable();
            $table->enum('residence_status', ['offshore', 'onshore'])->default('offshore')->nullable();
            $table->string('social_type', 191)->nullable();
            $table->enum('type', \App\Constants\UserConstant::TYPES)->default(\App\Constants\UserConstant::TYPE_PRE_REGISTER)->nullable();

            // Timestamps
            $table->timestamps(); // creates `created_at` and `updated_at`

            // Define foreign keys if necessary
            // $table->foreign('father_id')->references('id')->on('other_table')->onDelete('cascade');
            // Note: Uncomment and adjust the above lines for foreign keys to actual tables.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
