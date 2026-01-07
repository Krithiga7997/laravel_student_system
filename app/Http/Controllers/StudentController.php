<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Subject;


class StudentController extends Controller
{

    public function loginForm()
    {
        return view('student.login');
    }

    public function login(Request $request)
    {
        if (Auth::guard('student')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            return redirect('/student/dashboard');
        }
        return back()->with('error','Invalid Student Login');
    }

    public function dashboard()
    {
        $student = auth()->guard('student')->user();

        if ($student->status !== 'Verified') {
            return view('student.not_verified');
        }

        $subjects = Subject::where('department',$student->department)
            ->where('semester',$student->semester)
            ->get();

        return view('student.dashboard', compact('subjects'));
    }
}
