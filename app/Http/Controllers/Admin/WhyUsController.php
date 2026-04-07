<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WhyUs;

class WhyUsController extends Controller
{
    public function index() {
        $items = WhyUs::orderBy('order')->get();
        return view('admin.why-us.index', compact('items'));
    }

    public function create() { return view('admin.why-us.create'); }

    public function store(Request $request) {
        $request->validate(['title' => 'required|string|max:255']);
        $data = $request->only(['title','description','order']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['order'] = $request->order ?? WhyUs::max('order') + 1;
        WhyUs::create($data);
        return redirect()->route('admin.why-us.index')->with('success', 'Point added!');
    }

    public function edit(WhyUs $whyU) { return view('admin.why-us.edit', ['item' => $whyU]); }

    public function update(Request $request, WhyUs $whyU) {
        $request->validate(['title' => 'required|string|max:255']);
        $data = $request->only(['title','description','order']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $whyU->update($data);
        return redirect()->route('admin.why-us.index')->with('success', 'Point updated!');
    }

    public function destroy(WhyUs $whyU) {
        $whyU->delete();
        return back()->with('success', 'Point deleted!');
    }

    public function toggle(WhyUs $whyU) {
        $whyU->update(['is_active' => !$whyU->is_active]);
        return back()->with('success', 'Status updated!');
    }
}
