<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    //direct home page
    public function index()
    {
        $category = Category::get();
        $post = Post::paginate(4);
        return view('admin.post.index', compact('category', 'post'));
    }

    //post create
    public function postCreate(Request $request)
    {

        // dd($request->toArray());
        $validator = $this->checkPostValidation($request);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if (!empty($request->postImage)) {
            $file = $request->file('postImage');
            $fileName = uniqid() . '_' . $file->getClientOriginalName();

            $file->move(public_path() . '/postImage/', $fileName);

            $data = $this->getPostData($request, $fileName);
        } else {
            $data = $this->getPostData($request, NULL);
        }

        Post::create($data);

        return back();
    }

    //delete post
    public function deletePost($id)
    {
        $postData = Post::where('id', $id)->first();
        $dbImageName = $postData['image'];

        Post::where('id', $id)->delete();
        if (File::exists(public_path('') . '/postImage/' . $dbImageName)) {
            File::delete(public_path() . '/postImage/' . $dbImageName);
        }
        return back();
    }

    //redirect edit page
    public function editPost($id)
    {
        $postDetail = Post::where('id', $id)->first();
        $category = Category::get();
        $post = Post::get();
        return view('admin.post.update', compact('postDetail', 'category', 'post'));
    }

    //update post
    public function updatePost($id, Request $request)
    {
        // dd($id, $request->toArray());

        $validator = $this->checkPostValidation($request);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $this->requestUpdatePostData($request);

        if (isset($request->postImage)) {
            //get from client
            $file = $request->file('postImage');
            $fileName = uniqid() . '_' . $file->getClientOriginalName();

            $data['image'] = $fileName;


            //get image name from database
            $postData = Post::where('id', $id)->first();
            $dbImageName = $postData['image'];

            if (File::exists(public_path('') . '/postImage/' . $dbImageName)) {
                File::delete(public_path() . '/postImage/' . $dbImageName);
            }
            $file->move(public_path() . '/postImage/' , $fileName);

            Post::where('id', $id)->update($data);
        } else {
            Post::where('id', $id)->update($data);
        }
        return back();
    }

    private function requestUpdatePostData($request)
    {
        return [
            'title' => $request->postTitle,
            'description' => $request->postDescription,
            'category_id' => $request->postCategory,
            'updated_at' => Carbon::now()
        ];
    }

    //request user data
    private function getPostData($request, $fileName)
    {
        return [
            'title' => $request->postTitle,
            'description' => $request->postDescription,
            'category_id' => $request->postCategory,
            'image' => $fileName
        ];
    }
    //post validation
    private function checkPostValidation($request)
    {
        return Validator::make($request->all(), [
            'postTitle' => 'required',
            'postDescription' => 'required',
            'postCategory' => 'required'
        ]);
    }
}
