<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rc_data', function (Blueprint $table) {

            // --- Core identifiers ---
            if (!Schema::hasColumn('rc_data', 'chassis')) {
                $table->string('chassis', 50)->nullable()->after('chassis_no');
            }

            if (!Schema::hasColumn('rc_data', 'engine')) {
                $table->string('engine', 50)->nullable()->after('engine_no');
            }

            // --- Owner details ---
            if (!Schema::hasColumn('rc_data', 'owner')) {
                $table->string('owner', 100)->nullable()->after('owner_name');
            }

            if (!Schema::hasColumn('rc_data', 'ownerFatherName')) {
                $table->string('ownerFatherName', 100)->nullable()->after('father_name');
            }

            if (!Schema::hasColumn('rc_data', 'ownerCount')) {
                $table->string('ownerCount', 5)->nullable();
            }

            // --- Vehicle info ---
            if (!Schema::hasColumn('rc_data', 'vehicleManufacturerName')) {
                $table->string('vehicleManufacturerName', 100)->nullable()->after('maker');
            }

            if (!Schema::hasColumn('rc_data', 'vehicleColour')) {
                $table->string('vehicleColour', 50)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'type')) {
                $table->string('type', 20)->nullable()->comment('fuel/vehicle type from RC');
            }

            if (!Schema::hasColumn('rc_data', 'normsType')) {
                $table->string('normsType', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'bodyType')) {
                $table->string('bodyType', 50)->nullable();
            }

            // --- Registration & status ---
            if (!Schema::hasColumn('rc_data', 'status')) {
                $table->string('status', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'statusAsOn')) {
                $table->string('statusAsOn', 30)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'regAuthority')) {
                $table->string('regAuthority', 100)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleManufacturingMonthYear')) {
                $table->string('vehicleManufacturingMonthYear', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'rcExpiryDate')) {
                $table->string('rcExpiryDate', 30)->nullable();
            }

            // --- Insurance ---
            if (!Schema::hasColumn('rc_data', 'vehicleInsuranceCompanyName')) {
                $table->string('vehicleInsuranceCompanyName', 150)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleInsuranceUpto')) {
                $table->string('vehicleInsuranceUpto', 30)->nullable();
            }

            // --- Address ---
            if (!Schema::hasColumn('rc_data', 'presentAddress')) {
                $table->text('presentAddress')->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'permanentAddress')) {
                $table->text('permanentAddress')->nullable();
            }

            // --- Technical specs ---
            if (!Schema::hasColumn('rc_data', 'vehicleCubicCapacity')) {
                $table->string('vehicleCubicCapacity', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'grossVehicleWeight')) {
                $table->string('grossVehicleWeight', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'unladenWeight')) {
                $table->string('unladenWeight', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleSeatCapacity')) {
                $table->string('vehicleSeatCapacity', 10)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'wheelbase')) {
                $table->string('wheelbase', 20)->nullable();
            }

            // --- Flags ---
            if (!Schema::hasColumn('rc_data', 'blacklistStatus')) {
                $table->boolean('blacklistStatus')->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'isCommercial')) {
                $table->boolean('isCommercial')->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'dbResult')) {
                $table->boolean('dbResult')->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'partialData')) {
                $table->boolean('partialData')->nullable();
            }

            // --- API payload ---
            if (!Schema::hasColumn('rc_data', 'mmvResponse')) {
                $table->text('mmvResponse')->nullable();
            }

            // --- RC class (different from vehicle_class) ---
            if (!Schema::hasColumn('rc_data', 'class')) {
                $table->string('class', 50)->nullable();
            }
        });
    }

    public function down(): void
    {
        // intentionally left empty (safe for prod)
    }
};
