<?php

namespace App\Console\Commands;

use App\Artwork;
use Illuminate\Console\Command;

class GenerateThumb extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:thumb';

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
        $artworks = Artwork::where('image', '!=', null)->limit(10)->get();

        foreach ($artworks as $artwork) {
            $img = \Image::make($artwork->image);
            $img_name = substr($artwork->image, strrpos($artwork->image, '/') + 1);


            $img->fit(400, 473, function ($constraint) {
                $constraint->upsize();
            });

            $thumbnail_name = "thumbnail_" . $img_name;
            $thumbnail_link = URL('/') . "/storage/artworks/" . $thumbnail_name;

            $img->save(public_path() . "/storage/artworks/" . $thumbnail_name);
            $artwork->thumbnail = $thumbnail_link;
            $artwork->save();
        }


        return "FINISHED";
    }
}
