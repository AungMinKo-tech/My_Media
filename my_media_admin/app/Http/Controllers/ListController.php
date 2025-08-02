<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ListController extends Controller
{
    //direct admin list page
    public function index(){

        $userData = User::select('id', 'name', 'email', 'phone', 'address', 'gender')->get();

        // dd($user->toArray());

        return view('admin.list.index', compact('userData'));
    }

    //delete account
    public function deleteAccount($id){
        User::where('id', $id)->delete();

        return back()->with(['deleteSuccess'=>'User Account Deleted!']);
    }

    //search
    public function adminListSearch(Request $request){
        $userData = User::orWhere('name', 'like', '%'.$request->adminSearchKey.'%')
                    ->orWhere('email', 'like', '%'.$request->adminSearchKey.'%')
                    ->orWhere('phone', 'like', '%'.$request->adminSearchKey.'%')
                    ->orWhere('address', 'like', '%'.$request->adminSearchKey.'%')
                    ->get();

        return view('admin.list.index', compact('userData'));
        // dd($request->all());
    }
}
