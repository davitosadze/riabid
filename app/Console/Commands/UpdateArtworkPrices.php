<?php

namespace App\Console\Commands;

use App\Artwork;
use Illuminate\Console\Command;

class UpdateArtworkPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:prices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $artworks = Artwork::all();
        foreach ($artworks as $artwork) {
            $usd_price = round($artwork->buy_it_now / 2.56);
            $artwork->buy_it_now = $usd_price;
            $artwork->save();
        }
    }
}
