<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\News;
use App\Models\Report;
use App\Models\Partner;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects_count' => Project::count(),
            'news_count' => News::count(),
            'reports_count' => Report::count(),
            'partners_count' => Partner::count(),
        ];
        
        $recentProjects = Project::latest()->take(5)->get();
        $recentNews = News::latest()->take(5)->get();
        $recentUsers = \App\Models\User::latest()->take(5)->get();
        
        return view('dashboard', compact('stats', 'recentProjects', 'recentNews', 'recentUsers'));
    }
}
