<?php

namespace App\Http\Controllers;

use App\Http\Requests\SessionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function create(){
        return view('auth.login');
    }

    public function store(SessionRequest $request){
        $validated = $request->validated();

        if (! Auth::attempt($validated)){
            return back()->withErrors("Wrong credentials");
        }
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    public function destory(){
        Auth::logout();
        return redirect('/');
    }

}
