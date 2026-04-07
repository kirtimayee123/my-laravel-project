<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Team;

class TeamController extends Controller
{
    public function index() {
        $team = Team::orderBy('order')->get();
        return view('admin.team.index', compact('team'));
    }

    public function create() { return view('admin.team.create'); }

    public function store(Request $request) {
        $request->validate(['name' => 'required|string|max:255']);
        $data = $request->only(['name','role','bio','order']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['order'] = $request->order ?? Team::max('order') + 1;
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('uploads/team', 'public');
        }
        Team::create($data);
        return redirect()->route('admin.team.index')->with('success', 'Team member added!');
    }

    public function edit(Team $team) { return view('admin.team.edit', compact('team')); }

    public function update(Request $request, Team $team) {
        $request->validate(['name' => 'required|string|max:255']);
        $data = $request->only(['name','role','bio','order']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('uploads/team', 'public');
        }
        $team->update($data);
        return redirect()->route('admin.team.index')->with('success', 'Team member updated!');
    }

    public function destroy(Team $team)
    {
        // Delete photo if it exists
        if ($team->photo) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($team->photo);
        }

        // Delete the team member record
        $team->delete();

        return back()->with('success', 'Team member deleted and photo removed!');
    }

    public function toggle(Team $team) {
        $team->update(['is_active' => !$team->is_active]);
        return back()->with('success', 'Status updated!');
    }
}
