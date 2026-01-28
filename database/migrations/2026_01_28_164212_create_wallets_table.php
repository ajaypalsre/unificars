<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up()
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->unique();
            $table->decimal('balance', 15, 2)->default(0.00);
            $table->decimal('total_recharged', 15, 2)->default(0.00);
            $table->decimal('total_spent', 15, 2)->default(0.00);
            $table->enum('status', ['active', 'suspended', 'closed'])->default('active');
            $table->timestamps();
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->index('customer_id');
            $table->index('status');
        });
    }
    public function down()
    {
        Schema::dropIfExists('wallets');
    }
};