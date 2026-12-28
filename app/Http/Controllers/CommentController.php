<?php

namespace App\Http\Controllers;
use Validator;
use Illuminate\Http\Request;
use App\Comments;
use App\User;
use JWTAuth;

class CommentController extends Controller
{
    public function createComment(Request $request) {
        $validator = Validator::make($request->all(), [
            'artwork_id' => 'required',
            'comment' => 'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors(), 400);
        }

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $comment = new Comments();
        $comment->user_id =$user_id;
        $comment->artwork_id = $request->artwork_id;
        $comment->comment = $request->comment;
        $comment->save();

        return response()->json(["success" => "Comment created successfully"], 200);
    }

    public function getComments($artwork_id) {
        $comments = User::join("comments", "comments.user_id", "users.id")
        ->where("comments.artwork_id", $artwork_id)
        ->orderBy("comments.id", "desc")
        ->get();

        return response()->json($comments, 200);
    }

}
