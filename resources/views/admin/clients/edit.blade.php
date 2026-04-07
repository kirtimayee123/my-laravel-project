@extends('admin.layouts.app')
@section('title', 'Edit Client')
@section('content')
<div class="page-header"><h2>Edit: {{ $client->name }}</h2><a href="{{ route('admin.clients.index') }}" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
<form action="{{ route('admin.clients.update', $client) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card">
      <div class="st-card-header"><h3>Client Details</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Name *</label><input type="text" name="name" class="form-control-st" required value="{{ $client->name }}"></div>
        <div class="row g-3">
          <div class="col-md-4"><div class="form-group"><label class="form-label-st">Icon (Emoji)</label><input type="text" name="icon" class="form-control-st" value="{{ $client->icon }}"></div></div>
          <div class="col-md-4"><div class="form-group"><label class="form-label-st">Category</label><select name="category" class="form-control-st"><option value="club" {{ $client->category==="club"?"selected":"" }}>Club</option><option value="league" {{ $client->category==="league"?"selected":"" }}>League</option><option value="venue" {{ $client->category==="venue"?"selected":"" }}>Venue</option><option value="academy" {{ $client->category==="academy"?"selected":"" }}>Academy</option><option value="international" {{ $client->category==="international"?"selected":"" }}>International</option></select></div></div>
          <div class="col-md-4"><div class="form-group"><label class="form-label-st">Order</label><input type="number" name="order" class="form-control-st" value="{{ $client->order }}"></div></div>
        </div>
        @if($client->logo_image)<div style="margin-bottom:10px"><img src="{{ asset('storage/'.$client->logo_image) }}" style="height:50px;border-radius:4px;border:1px solid var(--dark-border)"></div>@endif
        <div class="form-group"><label class="form-label-st">New Logo Image</label><input type="file" name="logo_image" class="form-control-st" accept="image/*"></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Options</h3></div>
      <div class="st-card-body">
        <label class="form-check-st"><input type="checkbox" name="is_active" {{ $client->is_active?"checked":"" }}><span>Active (visible)</span></label>
        <div class="mt-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Save Changes</button></div>
      </div>
    </div>
  </div>
</div>
</form>
@endsection