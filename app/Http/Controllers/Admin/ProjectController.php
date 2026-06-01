<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'category_ar' => 'required',
            'category_en' => 'required',
            'description_ar' => 'required',
            'description_en' => 'required',
        ]);

        $project = new Project($request->all());
        $project->slug = Str::slug($request->title_en);
        
        if ($request->hasFile('image')) {
            $project->image = $request->file('image')->store('projects', 'public');
        }

        if ($request->has('wheel_color')) {
            $project->meta_data = json_encode(['color' => $request->wheel_color]);
        }

        $project->save();

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
    }

    public function edit(Project $project)
    {
        $meta = json_decode($project->meta_data, true);
        return view('admin.projects.edit', compact('project', 'meta'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title_en);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('projects', 'public');
        }

        if ($request->has('wheel_color')) {
            $data['meta_data'] = json_encode(['color' => $request->wheel_color]);
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully.');
    }
}
