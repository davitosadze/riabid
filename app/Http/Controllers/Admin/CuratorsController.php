<?php

namespace App\Http\Controllers\Admin;

use App\Artwork;
use App\CuratorBiography;
use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Contracts\Session\Session as SessionSession;
use Session;
use Illuminate\Http\Request;

class CuratorsController extends Controller
{
    public function makeChoice(Artwork $artwork)
    {
        $artwork->curator_id = Session::get('auth_id');
        $artwork->save();
        return redirect('/admin/artworks')->with('message', 'Artwork Updated!');
    }

    public function removeChoice(Artwork $artwork)
    {
        $artwork->curator_id = NULL;
        $artwork->save();

        return redirect('/admin/artworks')->with('message', 'Artwork Updated!');
    }

    public function myInformation()
    {
        $user = User::find(Session::get('auth_id'));
        return view('admin.curators.information', compact('user'));
    }

    public function updateInformation(Request $request)
    {

        $curator = User::find(Session::get('auth_id'));
        if ($curator->curatorBiography) {
            $biography = $curator->curatorBiography;
            $biography->curator_name = $request->get('curator_name');
            $biography->curator_biography = $request->get('curator_biography');
        } else {
            $biography = new CuratorBiography([
                "curator_name" =>  $request->get('curator_name'),
                "curator_biography" => $request->get('curator_biography'),
                "curator_id" => $curator->id
            ]);
        }

        if ($request->hasFile('image')) {
            $request->image->store('curators', 'public');
            $image = $request->image->hashName();
            $url = URL('/') . "/storage/curators/" . $image;
            $biography->image = $url;
        }

        $biography->save();
        return redirect()->back()->with('message', 'Curator Updated!');
    }
}
