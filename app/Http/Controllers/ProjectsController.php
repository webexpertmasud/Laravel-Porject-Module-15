<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use App\Models\Resume;

class ProjectsController extends Controller
{
    // Display a list of resumes
    public function index()
    {
        return view('templates.projects');
    }


   


}
