<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    public function index()
    {
        $members = TeamMember::orderBy('order_column')->get();
        return view('admin.team_members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.team_members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
            'role_ar' => 'required',
            'role_en' => 'required',
        ]);

        $member = new TeamMember($request->all());
        
        if ($request->hasFile('image')) {
            $member->image = $request->file('image')->store('team', 'public');
        }

        $member->order_column = TeamMember::count();
        $member->save();

        return redirect()->route('admin.team-members.index')->with('success', 'Team member added successfully.');
    }

    public function destroy(TeamMember $team_member)
    {
        $team_member->delete();
        return redirect()->route('admin.team-members.index')->with('success', 'Team member removed successfully.');
    }
}
