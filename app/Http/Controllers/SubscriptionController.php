<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Subscriptions;
use Validator;

class SubscriptionController extends Controller
{
    public function add(Request $request) {

        $validator = Validator::make($request->all(), [
            'email' => 'required',
        ]);

        if($validator->fails()){
            return response()->json($validator->errors(), 400);
        }


    	$sub = new Subscriptions();
    	$sub->email = $request->email;
    	$sub->save();

    	return response()->json(["success" => "Subscription successfully added"], 200);
    }
}
