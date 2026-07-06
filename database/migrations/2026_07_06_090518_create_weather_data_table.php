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
    Schema::create('weather_data', function (Blueprint $table) {
        $table->id();

        $table->foreignId('country_id')->constrained()->onDelete('cascade');

        $table->decimal('temperature', 5, 2);
        $table->integer('humidity');
        $table->decimal('wind_speed', 5, 2);

        $table->string('weather_condition');
        $table->string('alert_level')->nullable();

        $table->timestamp('observation_time');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_data');
    }
};
