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
        // Alter the enum definition using raw SQL statement as Doctrine does not support changing enum values natively well
        DB::statement("ALTER TABLE cars CHANGE COLUMN status status ENUM('pending', 'approved', 'rejected', 'sold') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original
        // Note: Any records with 'sold' status would be truncated or cause errors, so this is a potentially destructive down migration.
        // We will map 'sold' back to 'approved' before reverting to be safe if possible, or just revert the definition.
        DB::statement("UPDATE cars SET status = 'approved' WHERE status = 'sold'");
        DB::statement("ALTER TABLE cars CHANGE COLUMN status status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending'");
    }
};
