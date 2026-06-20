<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function login()
    {
        return view('auth.login');
    }


    public function prosesLogin(Request $request)
    {

        $request->validate([
            'email'=>'required',
            'password'=>'required'
        ]);


        $user = User::where(
            'email',
            $request->email
        )->first();


        if($user && Hash::check(
            $request->password,
            $user->password
        )){


            session([
                'login'=>true,
                'user'=>$user
            ]);


            return redirect('/admin');

        }


        return back()->with(
            'error',
            'Email atau password salah'
        );

    }


    public function logout()
    {

        session()->forget('login');

        return redirect('/login');

    }

}