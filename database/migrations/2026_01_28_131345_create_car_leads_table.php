<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('car_leads', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('email', 255);
            $table->string('mobile', 255);
            $table->string('state', 255)->nullable();
            $table->unsignedBigInteger('car_id')->nullable();
            $table->string('otp', 255)->nullable();
            $table->string('verify_otp', 255)->nullable();
            $table->integer('is_verify')
                ->default(0)
                ->comment('0 = not verified/expired, 1 = verified/used');

            $table->timestamps();

            // Foreign key
            $table->foreign('car_id')
                ->references('id')
                ->on('cars')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('car_leads');
    }
}