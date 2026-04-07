@extends('admin.layouts.app')
@section('title', 'Edit Team Member')
@section('content')
<div class="page-header"><h2>Edit: {{ $team->name }}</h2><a href="{{ route('admin.team.index') }}" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
<form action="{{ route('admin.team.update', $team) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card">
      <div class="st-card-header"><h3>Member Details</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Name *</label><input type="text" name="name" class="form-control-st" required value="{{ $team->name }}"></div>
        <div class="form-group"><label class="form-label-st">Role / Title</label><input type="text" name="role" class="form-control-st" value="{{ $team->role }}"></div>
        <div class="form-group"><label class="form-label-st">Bio</label><textarea name="bio" class="form-control-st" rows="4">{{ $team->bio }}</textarea></div>
        @if($team->photo)<div style="margin-bottom:10px"><img src="{{ asset('storage/'.$team->photo) }}" style="height:60px;width:60px;border-radius:50%;object-fit:cover;border:1px solid var(--dark-border)"></div>@endif
        <div class="form-group"><label class="form-label-st">New Photo</label><input type="file" name="photo" class="form-control-st" accept="image/*"></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Options</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Order</label><input type="number" name="order" class="form-control-st" value="{{ $team->order }}"></div>
        <label class="form-check-st"><input type="checkbox" name="is_active" {{ $team->is_active?"checked":"" }}><span>Active (visible)</span></label>
        <div class="mt-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Save</button></div>
      </div>
    </div>
  </div>
</div>
</form>
@endsection