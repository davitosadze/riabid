<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Press;

class PressController extends Controller
{
    public function index() {
        $press = Press::all();

        return response()->json($press, 200);
    }
}
