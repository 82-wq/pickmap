<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCountryTable extends Migration
{
    public function up()
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->mediumIncrements('id')->unsigned(); // Primary key field
            $table->string('name', 100); // Country name
            $table->char('iso3', 3)->nullable(); // ISO 3166-1 alpha-3
            $table->char('numeric_code', 3)->nullable(); // Numeric code
            $table->char('iso2', 2)->nullable(); // ISO 3166-1 alpha-2
            $table->string('phonecode')->nullable(); // Phone code
            $table->string('phone', 50)->nullable(); // Phone
            $table->string('capital')->nullable(); // Capital
            $table->string('currency')->nullable(); // Currency
            $table->string('currency_name')->nullable(); // Currency name
            $table->string('currency_symbol')->nullable(); // Currency symbol
            $table->string('tld')->nullable(); // Top-level domain
            $table->string('native')->nullable(); // Native name
            $table->string('region')->nullable(); // Region
            $table->string('subregion')->nullable(); // Subregion
            $table->text('timezones')->nullable(); // Timezones
            $table->text('translations')->nullable(); // Translations
            $table->decimal('latitude', 10, 8)->nullable(); // Latitude
            $table->decimal('longitude', 11, 8)->nullable(); // Longitude
            $table->string('emoji', 191)->nullable(); // Emoji
            $table->string('emojiU', 191)->nullable(); // Unicode emoji
            $table->timestamps(); // Created at and updated at fields
            $table->tinyInteger('flag')->default(1); // Flag
            $table->string('wikiDataId')->nullable(); // WikiData ID
        });
    }

    public function down()
    {
        Schema::dropIfExists('countries');
    }
}
