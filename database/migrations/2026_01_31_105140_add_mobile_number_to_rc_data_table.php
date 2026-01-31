<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rc_data', function (Blueprint $table) {

            if (!Schema::hasColumn('rc_data', 'mobileNumber')) {
                $table->string('mobileNumber', 20)->nullable()
                    ->after('ownerFatherName');
            }

        });
    }

    public function down(): void
    {
        Schema::table('rc_data', function (Blueprint $table) {
            if (Schema::hasColumn('rc_data', 'mobileNumber')) {
                $table->dropColumn('mobileNumber');
            }
        });
    }
};
