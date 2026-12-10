<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectsController extends Controller
{
    public function projectsHome() : View
    {
        return view('projects');
    }
}
