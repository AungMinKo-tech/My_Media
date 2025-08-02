<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrendPostController extends Controller
{
    //direct home page
    public function index(){
        $post = ActionLog::select('action_logs.*', 'posts.*', DB::raw('COUNT(action_logs.post_id) as post_count'))
            ->leftjoin('posts', 'posts.id', 'action_logs.post_id')
            ->groupby('action_logs.post_id')
            ->get();
            // ->paginate(5);

            // dd($post->toArray());

        return view('admin.trend_post.index', compact('post'));
    }

    //trend post details
    public function trendPostDetails($id){
        $post = Post::where('id', $id)->first();
        return view('admin.trend_post.details', compact('post'));
    }
}
