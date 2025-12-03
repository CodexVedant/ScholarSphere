<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hash;
use Auth;
use App\Models\User;
use App\Mail\ForgetPasswordMail;
use Mail;
use Str;

class AuthController extends Controller
{
    public function login(){
        // dd(Hash::make('123456'));
        if(!empty(Auth::check())){
            if(Auth::user()->user_type == 1)
            {
                return redirect('admin/dashboard');
            }
            else if(Auth::user()->user_type == 2)
            {
                return redirect('teacher/dashboard');
            }
            else if(Auth::user()->user_type == 3)
            {
                return redirect('student/dashboard');
            }
            else if(Auth::user()->user_type == 4)
            {
                return redirect('parent/dashboard');
            }
        }
        return view('auth.login');
    }

    
    public function Authlogin(Request $request){     
    $remember = !empty($request->remember)? true : false; 
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password],$remember))
        {     
            if(Auth::user()->user_type == 1)
            {
                return redirect('admin/dashboard');
            }
            else if(Auth::user()->user_type == 2)
            {
                return redirect('teacher/dashboard');
            }
            else if(Auth::user()->user_type == 3)
            {
                return redirect('student/dashboard');
            }
            else if(Auth::user()->user_type == 4)
            {
                return redirect('parent/dashboard');
            }
                   
        }
        else{
            return redirect()->back()->with('error', 'Invalid email or Password');
        }
    }

    public function forgetpassword(){
        return view('auth.forget');
    }

    public function PostForgetPassword(Request $request){
          $user = User::getEmailSingle($request->email);
          if(!empty($user))
          { 
            $user->remember_token = Str::random(30);
            $user->save();
            Mail::to($user->email)->send(new ForgetPasswordMail($user));
            return redirect()->back()->with('success', 'A password reset link has been sent to your email address..');
          }
          else{
            return redirect()->back()->with('error', 'Email not found');
          }
          
    }

    public function reset($remember_token)
    {
        $user = User::getTokenSingle($remember_token);
        if(!empty($user))
          { $data['user'] = $user;
            return view('auth.reset',$data);
          }
          else{
            abort(404);
          }
    }

    public function PostReset($token,Request $request )
    {
        if($request->password == $request->cpassword)
        {
            $user = User::getTokenSingle($token);
            $user->password = Hash::make($request->password);
            $user->remember_token=Str::random(30);
            $user->save();
            return redirect(url(''))->with('success', 'Password change successfully');
        }
        else{
            return redirect()->back()->with('error', 'Passwords do not match. Please enter again.');
        }
    }

    public function logout(){
        Auth::logout();
        return redirect(url(''));    
    }
}
