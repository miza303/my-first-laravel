<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home'); // ini artinya resources/views/home.blade.php
    }
    public function about()
    {
        return view('about'); // ini artinya resources/views/about.blade.php
    }

    public function study()
    {
        return view('study'); // resources/views/study.blade.php
    }

    public function experience()
    {
        return view('experience'); // resources/views/experience.blade.php
    }

    public function projects()
    {
        return view('projects'); // resources/views/projects.blade.php
    }
}
