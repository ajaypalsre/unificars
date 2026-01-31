<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rc_data', function (Blueprint $table) {

            // ---------- Core ----------
            if (!Schema::hasColumn('rc_data', 'regNo')) {
                $table->string('regNo', 50)->nullable()->collation('utf8mb4_bin')->index();
            }

            // ---------- Engine / Chassis ----------
            if (!Schema::hasColumn('rc_data', 'chassis')) {
                $table->string('chassis', 50)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'engine')) {
                $table->string('engine', 50)->nullable();
            }

            // ---------- Vehicle ----------
            if (!Schema::hasColumn('rc_data', 'vehicleManufacturerName')) {
                $table->string('vehicleManufacturerName', 100)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleColour')) {
                $table->string('vehicleColour', 50)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'type')) {
                $table->string('type', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'normsType')) {
                $table->string('normsType', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'bodyType')) {
                $table->string('bodyType', 50)->nullable();
            }

            // ---------- Owner ----------
            if (!Schema::hasColumn('rc_data', 'ownerCount')) {
                $table->string('ownerCount', 5)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'owner')) {
                $table->string('owner', 100)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'ownerFatherName')) {
                $table->string('ownerFatherName', 100)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'mobileNumber')) {
                $table->string('mobileNumber', 20)->nullable();
            }

            // ---------- Status ----------
            if (!Schema::hasColumn('rc_data', 'status')) {
                $table->string('status', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'statusAsOn')) {
                $table->string('statusAsOn', 30)->nullable();
            }

            // ---------- Registration ----------
            if (!Schema::hasColumn('rc_data', 'regAuthority')) {
                $table->string('regAuthority', 100)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'regDate')) {
                $table->string('regDate', 30)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleManufacturingMonthYear')) {
                $table->string('vehicleManufacturingMonthYear', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'rcExpiryDate')) {
                $table->string('rcExpiryDate', 30)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleTaxUpto')) {
                $table->string('vehicleTaxUpto', 30)->nullable();
            }

            // ---------- Insurance ----------
            if (!Schema::hasColumn('rc_data', 'vehicleInsuranceCompanyName')) {
                $table->string('vehicleInsuranceCompanyName', 150)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleInsuranceUpto')) {
                $table->string('vehicleInsuranceUpto', 30)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleInsurancePolicyNumber')) {
                $table->string('vehicleInsurancePolicyNumber', 50)->nullable();
            }

            // ---------- Finance ----------
            if (!Schema::hasColumn('rc_data', 'rcFinancer')) {
                $table->string('rcFinancer', 150)->nullable();
            }

            // ---------- Address ----------
            if (!Schema::hasColumn('rc_data', 'presentAddress')) {
                $table->text('presentAddress')->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'permanentAddress')) {
                $table->text('permanentAddress')->nullable();
            }

            // ---------- Technical ----------
            if (!Schema::hasColumn('rc_data', 'vehicleCubicCapacity')) {
                $table->string('vehicleCubicCapacity', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'grossVehicleWeight')) {
                $table->string('grossVehicleWeight', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'unladenWeight')) {
                $table->string('unladenWeight', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleCategory')) {
                $table->string('vehicleCategory', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'rcStandardCap')) {
                $table->string('rcStandardCap', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleCylindersNo')) {
                $table->string('vehicleCylindersNo', 10)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleSeatCapacity')) {
                $table->string('vehicleSeatCapacity', 10)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleSleeperCapacity')) {
                $table->string('vehicleSleeperCapacity', 10)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'vehicleStandingCapacity')) {
                $table->string('vehicleStandingCapacity', 10)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'wheelbase')) {
                $table->string('wheelbase', 20)->nullable();
            }

            // ---------- Pollution ----------
            if (!Schema::hasColumn('rc_data', 'vehicleNumber')) {
                $table->string('vehicleNumber', 20)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'puccNumber')) {
                $table->string('puccNumber', 50)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'puccUpto')) {
                $table->string('puccUpto', 30)->nullable();
            }

            // ---------- Permit ----------
            if (!Schema::hasColumn('rc_data', 'blacklistStatus')) {
                $table->boolean('blacklistStatus')->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'permitIssueDate')) {
                $table->string('permitIssueDate', 30)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'permitNumber')) {
                $table->string('permitNumber', 50)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'permitType')) {
                $table->string('permitType', 50)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'permitValidFrom')) {
                $table->string('permitValidFrom', 30)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'permitValidUpto')) {
                $table->string('permitValidUpto', 30)->nullable();
            }

            // ---------- National permit ----------
            if (!Schema::hasColumn('rc_data', 'nonUseStatus')) {
                $table->string('nonUseStatus', 30)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'nonUseFrom')) {
                $table->string('nonUseFrom', 30)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'nonUseTo')) {
                $table->string('nonUseTo', 30)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'nationalPermitNumber')) {
                $table->string('nationalPermitNumber', 50)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'nationalPermitUpto')) {
                $table->string('nationalPermitUpto', 30)->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'nationalPermitIssuedBy')) {
                $table->string('nationalPermitIssuedBy', 100)->nullable();
            }

            // ---------- Flags / API ----------
            if (!Schema::hasColumn('rc_data', 'isCommercial')) {
                $table->boolean('isCommercial')->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'nocDetails')) {
                $table->text('nocDetails')->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'dbResult')) {
                $table->boolean('dbResult')->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'partialData')) {
                $table->boolean('partialData')->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'mmvResponse')) {
                $table->text('mmvResponse')->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'financed')) {
                $table->boolean('financed')->nullable();
            }

            if (!Schema::hasColumn('rc_data', 'class')) {
                $table->string('class', 50)->nullable();
            }
        });
    }

    public function down(): void
    {
        // intentionally empty – safe rollback strategy for prod
    }
};
