<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToCuratorBiographyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('curator_biography', function (Blueprint $table) {
            $table->string("instagram_link")->nullable();
            $table->string("twitter_link")->nullable();
            $table->string("facebook_link")->nullable();
            $table->string("file")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('curator_biography', function (Blueprint $table) {
            //
        });
    }
}
