<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function index() {
        $testimonials = Testimonial::orderBy('order')->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create() { return view('admin.testimonials.create'); }

    public function store(Request $request) {
        $request->validate(['content' => 'required', 'author' => 'required']);
        $data = $request->only(['content','author','role','order']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['order'] = $request->order ?? Testimonial::max('order') + 1;
        Testimonial::create($data);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added!');
    }

    public function edit(Testimonial $testimonial) { return view('admin.testimonials.edit', compact('testimonial')); }

    public function update(Request $request, Testimonial $testimonial) {
        $request->validate(['content' => 'required', 'author' => 'required']);
        $data = $request->only(['content','author','role','order']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $testimonial->update($data);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated!');
    }

    public function destroy(Testimonial $testimonial) {
        $testimonial->delete();
        return back()->with('success', 'Testimonial deleted!');
    }

    public function toggle(Testimonial $testimonial) {
        $testimonial->update(['is_active' => !$testimonial->is_active]);
        return back()->with('success', 'Status updated!');
    }
}
