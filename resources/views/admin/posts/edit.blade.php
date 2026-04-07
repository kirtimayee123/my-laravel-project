@extends('admin.layouts.app')
@section('title', 'Edit Post')
@section('content')
<div class="page-header"><h2>Edit Post</h2><a href="{{ route('admin.posts.index') }}" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
<form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card">
      <div class="st-card-header"><h3>Post Content</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Title *</label><input type="text" name="title" class="form-control-st" required value="{{ $post->title }}"></div>
        <div class="form-group"><label class="form-label-st">Excerpt *</label><textarea name="excerpt" class="form-control-st" rows="3" required>{{ $post->excerpt }}</textarea></div>
        <div class="form-group"><label class="form-label-st">Full Content (HTML supported)</label><textarea name="content" class="form-control-st" rows="14">{{ $post->content }}</textarea></div>
        @if($post->featured_image)<div style="margin-bottom:10px"><img src="{{ asset('storage/'.$post->featured_image) }}" style="height:80px;border-radius:4px;border:1px solid var(--dark-border)"></div>@endif
        <div class="form-group"><label class="form-label-st">New Featured Image</label><input type="file" name="featured_image" class="form-control-st" accept="image/*"></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Post Options</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Category</label><input type="text" name="category" class="form-control-st" value="{{ $post->category }}"></div>
        <div class="form-group"><label class="form-label-st">Read Time</label><input type="text" name="read_time" class="form-control-st" value="{{ $post->read_time }}"></div>
        <div class="form-group"><label class="form-label-st">Icon (Emoji)</label><input type="text" name="icon" class="form-control-st" value="{{ $post->icon }}"></div>
        <div class="form-group"><label class="form-label-st">Order</label><input type="number" name="order" class="form-control-st" value="{{ $post->order }}"></div>
        <div class="mb-3"><label class="form-check-st"><input type="checkbox" name="is_featured" {{ $post->is_featured?"checked":"" }}><span>Featured post</span></label></div>
        <label class="form-check-st"><input type="checkbox" name="is_active" {{ $post->is_active?"checked":"" }}><span>Published (visible)</span></label>
        <div class="mt-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Save Changes</button></div>
      </div>
    </div>
  </div>
</div>
</form>
@endsection