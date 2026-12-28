<?php

namespace App\Console\Commands;

use App\Artwork;
use Illuminate\Console\Command;
use Symfony\Component\Console\Helper\Helper;

class GenerateThumbV2 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:thumb2';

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

        $artworks = Artwork::where('front_thumbnail', NULL)->get();

        foreach ($artworks as $artwork) {
            $img_name = substr($artwork->image, strrpos($artwork->image, '/') + 1);
            $rand_string = \Str::random(5);
            $thumbnail_name = "thumbnail" . $rand_string . "_" . $img_name;
            $thumbnail_link = URL('/') . "/storage/artworks/" . $thumbnail_name;

            $height = \Image::make($artwork->image)->height();
            $width = \Image::make($artwork->image)->width();
            $proportion = $width / $height;

            try {
                \Image::make($artwork->image)
                    ->resize(700, null, function ($constraint) {
                        $constraint->aspectRatio();
                    })
                    ->save(public_path() . "/storage/artworks/" . $thumbnail_name);
            } catch (\Exception $e) {
                dd($e->getMessage());
            }

            $artwork->front_thumbnail = $thumbnail_link;
            $artwork->save();
        }
    }
}
