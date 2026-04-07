@extends('admin.layouts.app')
@section('title', 'Blog / Insights')
@section('content')
<div class="page-header"><h2>Blog / Insights</h2><a href="{{ route('admin.posts.create') }}" class="btn-st primary"><i class="fas fa-plus"></i> New Post</a></div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Icon</th><th>Title</th><th>Category</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($posts as $p)
      <tr>
        <td style="font-size:1.4rem">{{ $p->icon }}</td>
        <td><div style="font-weight:600">{{ Str::limit($p->title,60) }}</div><div class="text-muted-st">{{ $p->read_time }}</div></td>
        <td><span class="badge-st new">{{ $p->category }}</span></td>
        <td>@if($p->is_featured)<span class="badge-st featured">Featured</span>@else<span class="text-muted-st">—</span>@endif</td>
        <td><span class="badge-st {{ $p->is_active ? "active" : "inactive" }}">{{ $p->is_active ? "Active" : "Hidden" }}</span></td>
        <td><div style="display:flex;gap:6px">
          <a href="{{ route("admin.posts.edit", $p) }}" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="{{ route("admin.posts.feature", $p) }}" method="POST" style="display:inline">@csrf<button class="btn-st warning sm" title="Set as featured"><i class="fas fa-star"></i></button></form>
          <form action="{{ route("admin.posts.toggle", $p) }}" method="POST" style="display:inline">@csrf<button class="btn-st secondary sm"><i class="fas fa-eye"></i></button></form>
          <form id="dp{{ $p->id }}" action="{{ route("admin.posts.destroy", $p) }}" method="POST" style="display:inline">@csrf @method("DELETE")<button type="button" onclick="confirmDelete('dp{{ $p->id }}')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection