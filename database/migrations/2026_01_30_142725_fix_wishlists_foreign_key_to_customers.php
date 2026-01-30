<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Drop the existing foreign key constraint
        DB::statement('ALTER TABLE wishlists DROP FOREIGN KEY wishlists_user_id_foreign');

        // Drop the unique constraint
        DB::statement('ALTER TABLE wishlists DROP INDEX wishlists_user_id_car_id_unique');

        // Rename the column from user_id to customer_id
        DB::statement('ALTER TABLE wishlists CHANGE user_id customer_id BIGINT UNSIGNED NOT NULL');

        // Add new foreign key pointing to customers table
        DB::statement('ALTER TABLE wishlists ADD CONSTRAINT wishlists_customer_id_foreign FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE');

        // Recreate the unique constraint with new column name
        DB::statement('ALTER TABLE wishlists ADD UNIQUE wishlists_customer_id_car_id_unique (customer_id, car_id)');
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Drop the customers foreign key
        DB::statement('ALTER TABLE wishlists DROP FOREIGN KEY wishlists_customer_id_foreign');

        // Drop the unique constraint
        DB::statement('ALTER TABLE wishlists DROP INDEX wishlists_customer_id_car_id_unique');

        // Rename back to user_id
        DB::statement('ALTER TABLE wishlists CHANGE customer_id user_id BIGINT UNSIGNED NOT NULL');

        // Restore original foreign key
        DB::statement('ALTER TABLE wishlists ADD CONSTRAINT wishlists_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE');

        // Recreate the unique constraint with original column name
        DB::statement('ALTER TABLE wishlists ADD UNIQUE wishlists_user_id_car_id_unique (user_id, car_id)');
    }
};