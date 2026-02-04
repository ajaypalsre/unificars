<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ReplaceEmailWithOfferInCarLeads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('car_leads', function (Blueprint $table) {
            $table->dropColumn('email');
            $table->integer('make_your_offer')->after('name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('car_leads', function (Blueprint $table) {
            $table->dropColumn('make_your_offer');
            $table->string('email')->nullable();
        });
    }
}
