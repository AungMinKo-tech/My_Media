<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    //direct category page
    public function index(){
        $category = Category::select('id', 'title', 'description')->get();
        return view('admin.category.index', compact('category'));
    }

    //create category
    public function createCategory(Request $request){
        $validator = $this->categoryValidation($request);

        if($validator->fails()){
            return back()
                        ->withErrors($validator)
                        ->withInput();
        }

        $dataInfo = $this->getData($request);
        Category::create($dataInfo);

        return back();
        // dd($request->toArray());
    }

    //delete category
    public function deleteCategory($id){
        Category::where('id', $id)->delete();

        return redirect()->route('admin#category');
    }

    //search category
    public function searchCategory(Request $request)  {

        $category = Category::where('title', 'like', '%'.$request->categorySearch.'%')->get();

        return redirect()->route('admin#category')->with(compact('category'));
    }

    //update category page redirect
    public function categoryEditPage($id){

        $category = Category::get();
        $updateData = Category::where('id', $id)->first();

        // dd($category->toArray());

        return view('admin.category.edit', compact('category', 'updateData'));
    }

    // update category
    public function updateCategory($id, Request $request){

        // dd($id);
        $validator = $this->categoryValidation($request);

        if($validator->fails()){
            return back()
                        ->withErrors($validator)
                        ->withInput();
        }

        $updateData = [
            'title' => $request->title,
            'description' => $request->description,
            'updated_at' => Carbon::now()
        ];

        Category::where('id', $id)->update($updateData);

        return redirect()->route('admin#category');

    }

    //get category data
    private function getData($request){
        return[
            'title' => $request->title,
            'description' => $request->description
        ];
    }

    //category validation check
    private function categoryValidation($request){
        return
            Validator::make($request->all(),[
            'title' => 'required|',
            'description' => 'required|'
        ],[
            'title.required' => 'ခေါင်းစဉ်ဖြည့်ရန် လိုအပ်ပါသည်။',
            'description.required' => 'ဖော်ပြချက် ဖြည့်ရန် လိုအပ်ပါသည်။'
        ]);
    }
}
