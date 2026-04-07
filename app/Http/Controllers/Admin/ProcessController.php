<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProcessStep;

class ProcessController extends Controller
{
    public function index() {
        $steps = ProcessStep::orderBy('order')->get();
        return view('admin.process.index', compact('steps'));
    }

    public function create() { return view('admin.process.create'); }

    public function store(Request $request) {
        $request->validate(['title' => 'required|string|max:255', 'step_number' => 'required|string|max:10']);
        $data = $request->only(['step_number','title','description','order']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['order'] = $request->order ?? ProcessStep::max('order') + 1;
        ProcessStep::create($data);
        return redirect()->route('admin.process.index')->with('success', 'Step added!');
    }

    public function edit(ProcessStep $process) { return view('admin.process.edit', compact('process')); }

    public function update(Request $request, ProcessStep $process) {
        $request->validate(['title' => 'required|string|max:255', 'step_number' => 'required|string|max:10']);
        $data = $request->only(['step_number','title','description','order']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $process->update($data);
        return redirect()->route('admin.process.index')->with('success', 'Step updated!');
    }

    public function destroy(ProcessStep $process) {
        $process->delete();
        return back()->with('success', 'Step deleted!');
    }

    public function toggle(ProcessStep $process) {
        $process->update(['is_active' => !$process->is_active]);
        return back()->with('success', 'Status updated!');
    }
}
