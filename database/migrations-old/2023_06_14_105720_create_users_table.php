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
            $table->bigIncrements('id');
            $table->unsignedBigInteger('father_id')->nullable();
            $table->unsignedBigInteger('mother_id')->nullable();
            $table->unsignedBigInteger('partner_id')->nullable();
            $table->unsignedInteger('country_id')->nullable();
            $table->integer('state_id')->nullable();
            $table->integer('city_id')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('en_first_name', 255)->nullable();
            $table->string('en_last_name', 255)->nullable();
            $table->string('avatar_url', 255)->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->dateTime('birth_date')->nullable();
            $table->boolean('is_death')->nullable()->default(false);
            $table->dateTime('death_date')->nullable();
            $table->string('avatar')->nullable();
            $table->string('national_code', 100)->nullable()->unique('national_code');
            $table->string('passport_number', 100)->nullable();
            $table->timestamp('passport_expired_at')->nullable();
            $table->string('country_code', 10)->nullable();
            $table->string('mobile')->nullable();
            $table->string('mobile_two', 20)->nullable();
            $table->string('email')->nullable()->unique();
            $table->string('email_two')->nullable();
            $table->string('api_token', 512)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->enum('relation_state', ['single', 'married', 'partner', 'divorce', 'deceased_spouse'])->nullable();
            $table->timestamp('married_at')->nullable();
            $table->dateTime('divorced_at')->nullable();
            $table->string('partner_name', 100)->nullable();
            $table->string('en_partner_name', 255)->nullable();
            $table->string('children_number', 12)->nullable();
            $table->string('children_names', 200)->nullable();
            $table->string('address', 500)->nullable();
            $table->boolean('is_education_force')->nullable()->default(false);
            $table->enum('education_last_certificate', ['dont_have', 'primary_school', 'first_high_school', 'diploma', 'pre-college', 'associate', 'bachelor', 'master', 'phd'])->nullable();
            $table->enum('education_status', ['not_send', 'pending', 'accepted', 'more_docs', 'rejected'])->nullable()->default('not_send');
            $table->boolean('is_work_experience_force')->nullable()->default(false);
            $table->enum('work_experience_status', ['not_send', 'pending', 'accepted', 'more_docs', 'rejected'])->nullable()->default('not_send');
            $table->boolean('is_language_certificate_force')->nullable()->default(false);
            $table->enum('language_certificate_status', ['not_send', 'pending', 'accepted', 'more_docs', 'rejected'])->nullable()->default('not_send');
            $table->enum('gap_status', ['not_send', 'pending', 'accepted', 'more_docs', 'rejected'])->nullable()->default('not_send');
            $table->enum('status', ['active', 'suspend', 'fake', 'pending'])->default('active');
            $table->enum('auth_status', ['pending', 'edited', 'rejected', 'accepted'])->nullable()->default('pending');
            $table->string('client_note', 1024)->nullable();
            $table->longText('system_note')->nullable();
            $table->text('description')->nullable();
            $table->enum('lang', ['en', 'fa'])->default('fa');
            $table->string('timezone', 190)->nullable()->default('Asia/Tehran');
            $table->string('format_date', 190)->nullable()->default('d/m/Y');
            $table->timestamp('ticket_date')->nullable();
            $table->rememberToken();
            $table->tinyInteger('can_change_theme')->default(0);
            $table->string('theme')->default('detached');
            $table->tinyInteger('can_change_theme_details')->default(1);
            $table->longText('theme_details')->nullable();
            $table->string('social_id')->nullable();
            $table->string('social_type')->nullable();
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
        Schema::dropIfExists('users');
    }
};
