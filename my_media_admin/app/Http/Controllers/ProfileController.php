<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    //direct home page
    public function index(){
        $id = Auth::user()->id;

        $userInfo = User::select('id', 'name', 'phone', 'address', 'gender', 'email')->where('id', $id)->first();

        // dd($userInfo->toArray());
        return view('admin.profile.index')->with(['user'=>$userInfo]);
    }

    //update profile
    public function updateProfile(Request $request){
        $userData = $this->getUserInfo($request);

        $validator = $this->userValidation($request);

        if($validator->fails()){
            return back()
                        ->withErrors($validator)
                        ->withInput();
        }

        User::where('id', Auth::user()->id)->update($userData);
        return back()->with(["updateSuccess"=>"Admin account updated"]);
    }

    //change Password Page redirect
    public function changePassword(){
        return view('admin.profile.changePassword');
    }

    //change password
    public function passwordChange(Request $request){
        $validator = $this->changePasswordValidation($request);

        if($validator->fails()){
            return back()
                    ->withErrors($validator)
                    ->withInput();
        }
        $dbData = User::where('id', Auth::user()->id)->first();

        $dbPassword = $dbData->password;

        $hashPassword = Hash::make($request->newPassword);

        $updateData = [
            'password' => $hashPassword,
            'updated_at' => Carbon::now()
        ];

        if(Hash::check( $request->password, $dbPassword)){
            User::where('id', Auth::user()->id)->update($updateData);
            return redirect()->route('dashboard');
        }
        else{
            return back()->with(['fail' => 'Fail....Please try again!']);
        }
    }

    //get userinfo
    private function getUserInfo($request){
        return [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'gender' => $request->gender
        ];
    }

    private function userValidation($request){
        return
            Validator::make($request->all(),[
            'name' => 'required|',
            'email' => 'required|'
        ],[
            'name.required' => 'အမည်ဖြည့်ရန် လိုအပ်ပါသည်။',
            'email.required' => 'email ဖြည့်ရန် လိုအပ်ပါသည်။'
        ]);
    }

    //password validation check
    private function changePasswordValidation($request){
        return Validator::make($request->all(), [
            'password' => 'required',
            'newPassword' => 'required|min:8',
            'confirmPassword' => 'required|same:newPassword|min:8'
        ],[
            'password.required' => 'လက်ရှိ စကားဝှက်ကို ဖြည့်စွက်ရန် လိုအပ်ပါသည်။',
            'newPassword.required' => 'စကားဝှက်အသစ်ဖြည့်စွက်ရန် လိုအပ်ပါသည်။',
            'newPassword.min' => 'စကားဝှက်သည် အနည်းဆုံး စာလုံး 8 လုံးဖြစ်ရမည်။',
            'confirmPassword.required' => 'စကားဝှက်ကို အတည်ပြုဖြည့်စွက်ရန် လိုအပ်ပါသည်။',
            'confirmPassword.same' => 'New Password & Confirm Password must be same!'
        ]);
    }
}
