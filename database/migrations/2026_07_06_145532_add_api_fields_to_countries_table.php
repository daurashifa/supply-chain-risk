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
        Schema::table('countries', function (Blueprint $table) {

            $table->string('iso_code', 3)->nullable()->after('name');

            $table->string('capital')->nullable()->after('iso_code');

            $table->string('subregion')->nullable()->after('region');

            $table->bigInteger('population')->nullable()->after('subregion');

            $table->decimal('latitude', 10, 6)->nullable()->after('population');

            $table->decimal('longitude', 10, 6)->nullable()->after('latitude');

            $table->string('flag_url')->nullable()->after('longitude');

            $table->string('currency_code', 10)->nullable()->after('currency');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('countries', function (Blueprint $table) {

            $table->dropColumn([
                'iso_code',
                'capital',
                'subregion',
                'population',
                'latitude',
                'longitude',
                'flag_url',
                'currency_code'
            ]);

        });
    }
};