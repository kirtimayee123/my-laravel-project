@extends('admin.layouts.app')
@section('title', 'Projects')
@section('content')
<div class="page-header">
  <h2>Projects / Work</h2>
  <a href="{{ route('admin.projects.create') }}" class="btn-st primary"><i class="fas fa-plus"></i> Add Project</a>
</div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Order</th><th>Project</th><th>Badge</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($projects as $p)
      <tr>
        <td class="text-muted-st">{{ $p->order }}</td>
        <td><div style="font-weight:600">{{ $p->title }}</div><div class="text-muted-st">{{ Str::limit($p->short_desc, 50) }}</div></td>
        <td><span class="badge-st {{ $p->badge_type==="red" ? "featured" : "new" }}">{{ $p->badge }}</span></td>
        <td>@if($p->is_featured)<span class="badge-st featured">Featured</span>@else<span class="text-muted-st">—</span>@endif</td>
        <td><span class="badge-st {{ $p->is_active ? "active" : "inactive" }}">{{ $p->is_active ? "Active" : "Hidden" }}</span></td>
        <td><div style="display:flex;gap:6px">
          <a href="{{ route("admin.projects.edit", $p) }}" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="{{ route("admin.projects.feature", $p) }}" method="POST" style="display:inline">@csrf<button type="submit" class="btn-st warning sm" title="Toggle featured"><i class="fas fa-star"></i></button></form>
          <form action="{{ route("admin.projects.toggle", $p) }}" method="POST" style="display:inline">@csrf<button type="submit" class="btn-st secondary sm"><i class="fas fa-{{ $p->is_active ? "eye-slash" : "eye" }}"></i></button></form>
          <form id="dp{{ $p->id }}" action="{{ route("admin.projects.destroy", $p) }}" method="POST" style="display:inline">@csrf @method("DELETE")<button type="button" onclick="confirmDelete('dp{{ $p->id }}')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection