<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HodAuthController extends Controller
{
    public function loginForm()
    {
        return view('hod.login');
    }

    public function login(Request $request)
    {
        if (Auth::guard('hod')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            return redirect('/hod/dashboard');
        }

        return back()->with('error','Invalid HOD Login');
    }
}
