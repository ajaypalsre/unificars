<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Revert any 'sold' status back to 'approved' to avoid data truncation issues
        DB::statement("UPDATE cars SET status = 'approved' WHERE status = 'sold'");

        // Alter enum to remove 'sold'
        DB::statement("ALTER TABLE cars CHANGE COLUMN status status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add 'sold' back if we reverse this revert
        DB::statement("ALTER TABLE cars CHANGE COLUMN status status ENUM('pending', 'approved', 'rejected', 'sold') DEFAULT 'pending'");
    }
};
