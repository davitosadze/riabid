<?php

namespace App\Http\Controllers;

use App\Collector;
use App\Transaction;
use App\Package;
use Collator;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Zorb\BOGPayment\Facades\BOGPayment;
use Validator;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::orderBy('price', 'asc')->get();
        return response()->json($packages, 200);
    }

    public function createTransaction(Request $request, Package $package)
    {
        $validator = Validator::make($request->all(), [
            'gallery' => 'required',
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $transaction = Transaction::create([
            "model_type" => "package",
            "model_id" => $package->id,
            "user_id" => $user_id,
            "status" => 0,
            "amount" => $package->price * 100,
        ]);

        $collector = Collector::create([
            "name" => $request->name,
            "phone" => $request->name,
            "email" => $request->name,
            "gallery" => $request->name,
            "package_id" => $package->id,
            "user_id" => $user_id,
            "status" => 0,
            "transaction_id" => $transaction->id
        ]);

        return response()->json([
            "transaction" => $transaction,
            "collector" => $collector
        ]);
    }

    public function createPayment(Transaction $transaction)
    {
        return BOGPayment::redirect([
            'o.transaction_id' => $transaction->id,
            'o.is_package' => true
        ], false);
    }
}
