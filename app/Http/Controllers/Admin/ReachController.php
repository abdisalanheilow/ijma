<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reach;
use Illuminate\Http\Request;

class ReachController extends Controller
{
    public function index()
    {
        $reaches = Reach::orderBy('order_column')->get();
        return view('admin.reaches.index', compact('reaches'));
    }

    public function create()
    {
        return view('admin.reaches.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
        ]);

        $reach = new Reach($request->all());
        $reach->order_column = Reach::count();
        $reach->save();

        return redirect()->route('admin.reaches.index')->with('success', 'Reach area added successfully.');
    }

    public function edit(Reach $reach)
    {
        return view('admin.reaches.edit', compact('reach'));
    }

    public function update(Request $request, Reach $reach)
    {
        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
        ]);

        $reach->update($request->all());

        return redirect()->route('admin.reaches.index')->with('success', 'Reach area updated successfully.');
    }

    public function destroy(Reach $reach)
    {
        $reach->delete();
        return redirect()->route('admin.reaches.index')->with('success', 'Reach area deleted successfully.');
    }
}
