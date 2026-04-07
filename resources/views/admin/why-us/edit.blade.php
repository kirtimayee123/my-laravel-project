@extends('admin.layouts.app')
@section('title', 'Edit Why Us Point')
@section('content')
<div class="page-header"><h2>Edit Point</h2><a href="{{ route('admin.why-us.index') }}" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
<form action="{{ route('admin.why-us.update', $item) }}" method="POST">
@csrf @method('PUT')
<div class="st-card">
  <div class="st-card-header"><h3>Point Details</h3></div>
  <div class="st-card-body">
    <div class="form-group"><label class="form-label-st">Title *</label><input type="text" name="title" class="form-control-st" required value="{{ $item->title }}"></div>
    <div class="form-group"><label class="form-label-st">Description</label><textarea name="description" class="form-control-st" rows="3">{{ $item->description }}</textarea></div>
    <div class="row g-3 align-items-end">
      <div class="col-md-4"><div class="form-group mb-0"><label class="form-label-st">Order</label><input type="number" name="order" class="form-control-st" value="{{ $item->order }}"></div></div>
      <div class="col-md-4"><label class="form-check-st"><input type="checkbox" name="is_active" {{ $item->is_active?"checked":"" }}><span>Active (visible)</span></label></div>
      <div class="col-md-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Save Changes</button></div>
    </div>
  </div>
</div>
</form>
@endsection