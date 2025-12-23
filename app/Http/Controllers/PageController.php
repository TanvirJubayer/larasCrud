<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function hello(){
        return view('hello');
    }

  
    public function index()
    {
        return view('student.users.index');
    }

    public function create()
    {
        return view('student.users.create');
    }
}
