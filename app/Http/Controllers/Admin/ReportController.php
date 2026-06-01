<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::latest()->get();
        return view('admin.reports.index', compact('reports'));
    }

    public function create()
    {
        return view('admin.reports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'file' => 'required|mimes:pdf,doc,docx,jpg,png|max:10240',
        ]);

        $report = new Report($request->all());
        
        if ($request->hasFile('file')) {
            $report->file_path = $request->file('file')->store('reports', 'public');
            $report->size = round($request->file('file')->getSize() / 1024 / 1024, 2) . ' MB';
        }

        $report->is_active = $request->has('is_active');
        $report->save();

        return redirect()->route('admin.reports.index')->with('success', 'Report uploaded successfully.');
    }

    public function destroy(Report $report)
    {
        $report->delete();
        return redirect()->route('admin.reports.index')->with('success', 'Report deleted successfully.');
    }
}
