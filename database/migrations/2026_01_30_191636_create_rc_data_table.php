<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rc_data', function (Blueprint $table) {
            $table->id();

            // Core RC fields
            $table->string('regNo')->index();          // UP12AB9999
            $table->string('owner_name')->nullable();
            $table->string('father_name')->nullable();
            $table->string('vehicle_class')->nullable();
            $table->string('vehicle_type')->nullable();
            $table->string('fuel_type')->nullable();

            // Vehicle details
            $table->string('maker')->nullable();
            $table->string('model')->nullable();
            $table->string('engine_no')->nullable();
            $table->string('chassis_no')->nullable();

            // Dates
            $table->date('registration_date')->nullable();
            $table->date('fitness_upto')->nullable();
            $table->date('insurance_upto')->nullable();
            $table->date('pollution_upto')->nullable();

            // Location
            $table->string('rto_code')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();

            // Extra / API response storage
            $table->json('raw_response')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rc_data');
    }
};
