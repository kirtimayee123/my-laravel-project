@extends('admin.layouts.app')
@section('title', 'Edit Testimonial')
@section('content')
<div class="page-header"><h2>Edit Testimonial</h2><a href="{{ route('admin.testimonials.index') }}" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
<form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST">
@csrf @method('PUT')
<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card">
      <div class="st-card-header"><h3>Testimonial</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Content *</label><textarea name="content" class="form-control-st" rows="4" required>{{ $testimonial->content }}</textarea></div>
        <div class="row g-3">
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Author Name *</label><input type="text" name="author" class="form-control-st" required value="{{ $testimonial->author }}"></div></div>
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Role / Company</label><input type="text" name="role" class="form-control-st" value="{{ $testimonial->role }}"></div></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Options</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Order</label><input type="number" name="order" class="form-control-st" value="{{ $testimonial->order }}"></div>
        <div class="mb-3"><label class="form-check-st"><input type="checkbox" name="is_featured" {{ $testimonial->is_featured?"checked":"" }}><span>Featured</span></label></div>
        <label class="form-check-st"><input type="checkbox" name="is_active" {{ $testimonial->is_active?"checked":"" }}><span>Active</span></label>
        <div class="mt-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Save</button></div>
      </div>
    </div>
  </div>
</div>
</form>
@endsection