<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up()
    {
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wallet_id');
            $table->unsignedBigInteger('customer_id');
            $table->enum('transaction_type', ['recharge', 'debit', 'refund', 'bonus'])->default('recharge');
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_before', 15, 2);
            $table->decimal('balance_after', 15, 2);
            $table->string('payment_method')->nullable();
            $table->string('payment_id')->nullable();
            $table->string('order_id')->nullable();
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending');
            $table->json('metadata')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->foreign('wallet_id')->references('id')->on('wallets')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->index('wallet_id');
            $table->index('customer_id');
            $table->index('transaction_type');
            $table->index('status');
            $table->index('created_at');
        });
    }
    public function down()
    {
        Schema::dropIfExists('wallet_transactions');
    }
};