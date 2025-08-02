<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class ApiPostController extends Controller
{
    //get all post
    public function getAllPost(){
        $post = Post::get();

        return response()->json([
            'status' => 'success',
            'post' => $post
        ]);
    }

    //search post
    public function postSearch(Request $request){
        $post = Post::where('title', 'like', '%'.$request->key.'%')->get();
        return response()->json([
            'searchData' => $post
        ]);
    }

    //post detail
    public function postDetails(Request $request){
        $id = $request->postId;
        $post = Post::where('id', $id)->first();

        return response()->json([
            'post' => $post
        ]);
    }
}
