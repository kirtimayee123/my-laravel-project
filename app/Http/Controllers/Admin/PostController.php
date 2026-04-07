<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class PostController extends Controller
{
    public function index() {
        $posts = Post::orderBy('order')->get();
        return view('admin.posts.index', compact('posts'));
    }

    public function create() {
        return view('admin.posts.create');
    }

    public function store(Request $request) {
        $request->validate(['title' => 'required|string|max:500', 'excerpt' => 'required|string']);
        $data = $request->only(['title','excerpt','content','category','read_time','icon','order']);
        $data['slug'] = Str::slug($request->title);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['order'] = $request->order ?? Post::max('order') + 1;
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('uploads/insights', 'public');
        }
        Post::create($data);
        return redirect()->route('admin.posts.index')->with('success', 'Post created!');
    }

    public function edit(Post $post) {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post) {
        $request->validate(['title' => 'required|string|max:500', 'excerpt' => 'required|string']);
        $data = $request->only(['title','excerpt','content','category','read_time','icon','order']);
        $data['slug'] = Str::slug($request->title);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('uploads/insights', 'public');
        }
        $post->update($data);
        return redirect()->route('admin.posts.index')->with('success', 'Post updated!');
    }

    public function destroy(Post $post)
    {
        // Delete the featured image from storage if it exists
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        // Delete the post record
        $post->delete();

        return back()->with('success', 'Post deleted and image removed!');
    }


    public function toggle(Post $post) {
        $post->update(['is_active' => !$post->is_active]);
        return back()->with('success', 'Post status updated!');
    }

    public function feature(Post $post) {
        Post::where('is_featured', 1)->update(['is_featured' => 0]);
        $post->update(['is_featured' => 1]);
        return back()->with('success', 'Featured post updated!');
    }
}
