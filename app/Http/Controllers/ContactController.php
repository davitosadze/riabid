<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Contact;
use Illuminate\Support\Facades\Mail;
use Validator;

class ContactController extends Controller
{
    public function send(Request $req)
    {

        $validator = Validator::make($req->all(), [
            'email' => 'required',
            'description' => 'required',
            'name' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $contact = new Contact();
        $contact->email = $req->email;
        $contact->description = $req->description;
        $contact->name = $req->name;
        $contact->save();


        $toEmail = "riakeburia@gmail.com";
        $toName = "Ria";
        $toSubject = "New notification on RiaBid";
        Mail::send(
            'email.contact',
            ['name' => $contact->name, 'email' => $contact->email, 'description' => $contact->description],
            function ($mail) use ($toEmail, $toName, $toSubject) {
                $mail->from(getenv('MAIL_FROM_ADDRESS'), "RiaBid");
                $mail->to($toEmail, $toName);
                $mail->subject($toSubject);
            }
        );

        return response()->json(["success" => "Message successfully sent"], 200);
    }
}
