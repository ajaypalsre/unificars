<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvincibleTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invincible_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invincible_wallet_id')->constrained()->onDelete('cascade');
            $table->string('transaction_type'); // 'deposit', 'api_cost'
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_before', 15, 2);
            $table->decimal('balance_after', 15, 2);

            // Tracking Details
            $table->string('api_endpoint')->nullable(); // e.g., /api/v1/vehicle-data
            $table->string('method')->nullable();       // GET, POST
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->json('server_info')->nullable();    // Hostname, headers, etc.
            $table->json('browser_info')->nullable();   // Parsed browser details
            $table->string('status')->default('success');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invincible_transactions');
    }
}
