<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Press;

class PressController extends Controller
{
    public function index() {
        $press = Press::all();


        return view("admin.press.press", compact("press"));
    }

    public function add() {
        return view("admin.press.add_press");
    }

    public function insert(Request $req) {
        $press = new Press();
        $press->title = $req->title;
        $press->press_link = $req->press_link;

        if($req->hasFile("image")) {
            $req->image->store('press', 'public');
            $image = $req->image->hashName();
            $url = URL('/') . "/storage/press/" . $image;
            $press->image_link = $url;

        }
        $press->save();

        return redirect('/admin/press')->with('message', 'Press successfully added!');

    }
    

    public function press($press_id) {
        $press = Press::find($press_id);

        return view("admin.press.edit_press", compact("press"));
    }

    public function update(Request $req, $press_id) {
        $press = Press::find($press_id);
        $press->title = $req->title;
        $press->press_link = $req->press_link;
        $press->save();

        return redirect('/admin/press')->with('message', 'Press successfully updated!');

    }

    public function delete($press_id) {
        Press::find($press_id)->delete();

        return redirect('/admin/press')->with('message', 'Press successfully deleted!');
    }

}
