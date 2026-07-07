<?php

namespace App\Http\Controllers\Admin;

use App\Models\Team;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::orderBy('id', 'desc')->get();
        return view('admin.teams.index', compact('teams'));
    }

    public function create()
    {
        return view('admin.teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
            'type' => 'required',
            'description' => 'sometimes|nullable',
            'image' => 'required|image',
        ]);

        $imagePath = $request->file('image')->store('teams', 'public');

        Team::create([
            'name' => $request->name,
            'role' => $request->role,
            'type' => $request->type,
            'description' => $request->description,
            'image' => $imagePath,
            'active' => $request->has('active')
        ]);

        return redirect()->route('teams.index')->with('success', 'Team created successfully.');
    }

    public function edit(Team $team)
    {
        return view('admin.teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
  
        $request->validate([
            'role' => 'required',            
            'name' => 'required',
            'type' => 'required',
            'description' => 'sometimes|nullable',
        ]);
        $data = [
            'name' => $request->name,
            'role' => $request->role,
            'type' => $request->type,
            'description' => $request->description,
            'active' => $request->has('active'),
        ];

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('teams', 'public');
            $team->update(['image' => $imagePath]);
             $data['image'] = $imagePath;
        }

        $team->update($data);

        return redirect()->route('teams.index')->with('success', 'Team updated successfully.');
    }

    public function destroy(Team $team)
    {
        $team->delete();
        return redirect()->route('teams.index')->with('success', 'Team deleted successfully.');
    }

    public function toggleActive(Team $team)
    {
        $team->active = !$team->active;
        $team->save();
        return redirect()->route('teams.index')->with('success', 'Team status updated successfully.');
    }
}