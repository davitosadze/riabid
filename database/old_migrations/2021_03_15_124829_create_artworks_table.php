<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArtworksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('artworks', function (Blueprint $table) {
            $table->id();
            $table->string("title");
            $table->integer("on_auction")->default(0);
            $table->unsignedBigInteger("artist_id");
            $table->integer("bidders_count")->default(0);
            $table->integer("product_type");
            $table->float('current_bid', 8, 2);
            $table->float('buy_it_now', 8, 2);
            $table->mediumText("description");
            $table->timestamp('end_time', $precision = 0);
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
        Schema::dropIfExists('artworks');
    }
}
