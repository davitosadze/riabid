<?php

namespace App\Http\Controllers;

use App\CoverImage;
use App\PageContent;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function cover_images()
    {
        $cover_images = CoverImage::orderBy("priority", "desc")->get();
        return response()->json($cover_images, 200);
    }

    public function pages()
    {
        $pages = PageContent::all();
        return response()->Json($pages, 200);
    }
}
