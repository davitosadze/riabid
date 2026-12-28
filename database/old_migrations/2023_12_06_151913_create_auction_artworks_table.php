<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuctionArtworksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('auction_artworks', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('artwork_id')->unsigned()->index();
            $table->foreign('artwork_id')->references('id')->on('artworks')->onDelete('cascade');

            $table->bigInteger('auction_id')->unsigned()->index();
            $table->foreign('auction_id')->references('id')->on('auctions')->onDelete('cascade');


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
        Schema::dropIfExists('auction_artworks');
    }
}
