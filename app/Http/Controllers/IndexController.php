<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function experience()
    {
        return view('experience');
    }

    public function skills()
    {
        return view('skills');
    }

    public function education() {
        return view('education');
    }

    public function interests(){
        return view('interest');
    }

    public function contact(){
        return view('contact');
    }
}
