<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentAuthController extends Controller
{
    public function registerForm()
    {
        return view('student.register');
    }

    public function register(Request $request)
    {
        Student::create([
            'name' => $request->name,
            'register_number' => $request->register_number,
            'email' => $request->email,
            'department' => $request->department,
            'semester' => $request->semester,
            'password' => bcrypt($request->password),
            'status' => 'Pending'
        ]);

        return back()->with(
            'msg',
            'Registration submitted. Await HOD verification.'
        );
    }
}
