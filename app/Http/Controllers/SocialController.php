<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Facades\Socialite;
use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class SocialController extends Controller
{
    public function gmailRedirect()
    {
        return Socialite::driver('google')->redirect();
    }
    public function gmailCallback(Request $request)
    {
        $user = Socialite::driver('google')->user();


        $existing = User::where('email', $user->email)->first();
        if ($existing) {
            $token = JWTAuth::customClaims(['user_id' => $existing->id])->fromUser($existing);
        } else {
            $newUser = User::create([
                "name" => $user->name,
                "google_id" => $user->google_id,
                "email" => $user->email,
                "account_type" => 1
            ]);

            $token = JWTAuth::customClaims(['user_id' => $newUser->id])->fromUser($newUser);
        }
        return response()->json($token);
    }

    public function registerToken(Request $request)
    {
        $response = Http::withToken($request->get("token"))
            ->withHeaders([
                'Authorization' => 'Bearer ' . $request->get('token'),
                'Accept' => 'application/json',
            ])

            ->get('https://www.googleapis.com/oauth2/v1/userinfo');

        if ($response->successful()) {
            $userInfo = $response->json();
            $existing = User::where('email', $userInfo["email"])->first();

            if ($existing) {
                $token = JWTAuth::customClaims(['user_id' => $existing->id])->fromUser($existing);
            } else {
                $newUser = User::create([
                    "name" => $userInfo["name"],
                    "google_id" => $userInfo["id"],
                    "email" => $userInfo["email"],
                    "account_type" => 1
                ]);

                $token = JWTAuth::customClaims(['user_id' => $newUser->id])->fromUser($newUser);
            }
            return response()->json($token);
        } else {
            // Handle error
            $errorMessage = $response->json()['error']['message'];
            return response()->json($errorMessage);
        }
    }
}
