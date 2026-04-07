<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectTag;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class ProjectController extends Controller
{
    public function index() {
        $projects = Project::withCount('tags')->orderBy('order')->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create() {
        return view('admin.projects.create');
    }

    public function store(Request $request) {
        $request->validate(['title' => 'required|string|max:255']);
        $data = $request->only(['title','badge','badge_type','thumb_text','challenge','outcome','short_desc','order']);
        $data['slug'] = Str::slug($request->title);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['order'] = $request->order ?? Project::max('order') + 1;
        if ($request->hasFile('thumb_image')) {
            $data['thumb_image'] = $request->file('thumb_image')->store('uploads/work', 'public');
        }
        Project::create($data);
        return redirect()->route('admin.projects.index')->with('success', 'Project created!');
    }

    public function edit(Project $project) {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project) {
        $request->validate(['title' => 'required|string|max:255']);
        $data = $request->only(['title','badge','badge_type','thumb_text','challenge','outcome','short_desc','order']);
        $data['slug'] = Str::slug($request->title);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        if ($request->hasFile('thumb_image')) {
            $data['thumb_image'] = $request->file('thumb_image')->store('uploads/work', 'public');
        }
        $project->update($data);
        return redirect()->route('admin.projects.index')->with('success', 'Project updated!');
    }


    public function destroy(Project $project) {
        // Delete image if exists
        if ($project->thumb_image) {
            Storage::disk('public')->delete($project->thumb_image);
        }

        $project->delete();
        return back()->with('success', 'Project deleted!');
    }


    public function toggle(Project $project) {
        $project->update(['is_active' => !$project->is_active]);
        return back()->with('success', 'Project status updated!');
    }

    public function feature(Project $project) {
        $project->update(['is_featured' => !$project->is_featured]);
        return back()->with('success', 'Project featured status updated!');
    }

    public function reorder(Request $request) {
        foreach ($request->order as $i => $id) {
            Project::where('id', $id)->update(['order' => $i + 1]);
        }
        return response()->json(['success' => true]);
    }

    public function addTag(Request $request, Project $project)
    {
        $request->validate(['tag' => 'required|string|max:100']);
        $tag = ProjectTag::create([
            'project_id' => $project->id,
            'tag'        => $request->tag,
            'order'      => ProjectTag::where('project_id', $project->id)->max('order') + 1,
        ]);
        return response()->json(['success' => true, 'tag' => $tag]);
    }

    public function deleteTag(ProjectTag $tag)
    {
        $tag->delete();
        return response()->json(['success' => true]);
    }
}
