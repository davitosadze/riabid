<?php

namespace App\Console\Commands;

use App\Artwork;
use Illuminate\Console\Command;

class UpdateArtistPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:artistprices';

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
            $profit = $artwork->buy_it_now - $artwork->artist_price;
            if ($profit <= 0) {
                $artwork->artist_price = ($artwork->buy_it_now / 130) * 100;
                $artwork->save();
            }
        }
    }
}
