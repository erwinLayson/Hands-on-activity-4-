<?php

namespace App\Http\Controllers;


class StudentController extends Controller
{
    public function index()
    {
      $students = [
        ['name' => 'John Doe', 'status' => 'active', ],
        ['name' => 'Jane Smith', 'status' => 'inactive', ],
        ['name' => 'Alice Johnson', 'status' => 'active', ],
      ];
        return view('students.index', compact('students'));
    }

    public function show() {
      return view('students.dashboard');
    }
}