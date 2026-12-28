<?php

namespace App\Http\Controllers;

use App\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index() {
        $posts = Post::orderBy("id", "desc")->get();
        return response()->json($posts, 200);
    }

    public function details(Post $post) {
        return response()->json($post, 200);

    }
}
