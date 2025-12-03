<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function old()
    {   
        //$data['getRecord']= User::getAdmin();
        $data['header_title'] = "Change Password";
        return view('profile.change_password', $data);
    }

    public function new(Request $request)
    {   
        dd($request->all());
    }
}
