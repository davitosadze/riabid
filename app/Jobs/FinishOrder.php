<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Artist;
use App\Artwork;
use App\OrderItems;
use App\User;
use Illuminate\Support\Facades\Mail;

class FinishOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $seller_id;
    protected $owner_id;
    protected $artwork_id;
    public function __construct($seller_id, $owner_id, $artwork_id)
    {
        $this->seller_id = $seller_id;
        $this->owner_id = $owner_id;
        $this->artwork_id = $artwork_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $artwork = Artwork::find($this->artwork_id);
        $user = User::find($this->seller_id);
        $name = $user->name;

        $artwork_name = $artwork->title;
        $artist = Artist::find($artwork->artist_id);


        $email = $user->email;
        $riaEmail = "riakeburia@gmail.com";


        $subjectSold = "Artwork Sold";

        Mail::send(
            'email.sold',
            ['artwork_id' => $artwork->id, 'name' => $name, 'artwork_name' => $artwork_name],
            function ($mail) use ($email, $name, $subjectSold) {
                $mail->from(getenv('MAIL_FROM_ADDRESS'), "RiaBid");
                $mail->to($email, $name);
                $mail->subject($subjectSold);
            }
        );


        Mail::send(
            'email.sold',
            ['name' => $name, 'artwork_id' => $artwork->id, 'artwork_name' => $artwork_name],
            function ($mail) use ($riaEmail, $name, $subjectSold) {
                $mail->from(getenv('MAIL_FROM_ADDRESS'), "RiaBid");
                $mail->to($riaEmail, $name);
                $mail->subject($subjectSold);
            }
        );

        $subjectBuy = "You successfully bought artwork";
        $buyUser = User::find($this->owner_id);
        $buyEmail = $buyUser->email;
        $buyName = $buyUser->name;

        Mail::send(
            'email.buy',
            ['artwork_id' => $artwork->id, 'name' => $buyName, 'artwork_name' => $artwork_name, 'artist_name' => $artist->display_name],
            function ($mail) use ($buyEmail, $buyName, $subjectBuy) {
                $mail->from(getenv('MAIL_FROM_ADDRESS'), "RiaBid");
                $mail->to($buyEmail, $buyName);
                $mail->subject($subjectBuy);
            }
        );
    }
}
