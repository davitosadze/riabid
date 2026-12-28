<?php

namespace App\Console\Commands;

use App\Artwork;
use Illuminate\Console\Command;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;
use Spatie\ImageOptimizer\OptimizerChainFactory;

class OptimizeImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'optimize:images';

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
        $optimizerChain = OptimizerChainFactory::create();

        $optimizerChain->optimize('/Applications/XAMPP/xamppfiles/htdocs/Sites/metabooking/public/front/profile/css/test1.jpg');
        // $optimizerChain = OptimizerChainFactory::create();
        // $optimizerChain->optimize("/artworks/dSRyIvXlSIbXGVVewPU0HfKzvkRXK8NoI8yw8QSU.jpeg");
    }
}
