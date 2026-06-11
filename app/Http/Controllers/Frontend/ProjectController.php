<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function show($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        
        $navProjects = Project::all();
        return view('pages.project-detail', compact('project', 'settings', 'navProjects'));
    }
}
