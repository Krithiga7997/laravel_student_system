<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class HodController extends Controller
{
    public function index()
    {
        $students = Student::where('department', auth()->guard('hod')->user()->department)
            ->where('status','Pending')
            ->get();

        return view('hod.dashboard', compact('students'));
    }

    public function approve($id)
    {
        Student::where('id',$id)->update(['status'=>'Verified']);
        return back();
    }
}

