@extends('admin.layouts.app')
@section('title', 'Testimonials')
@section('content')
<div class="page-header"><h2>Testimonials</h2><a href="{{ route('admin.testimonials.create') }}" class="btn-st primary"><i class="fas fa-plus"></i> Add</a></div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Author</th><th>Content</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($testimonials as $t)
      <tr>
        <td><div style="font-weight:600">{{ $t->author }}</div><div class="text-muted-st">{{ $t->role }}</div></td>
        <td class="text-muted-st">{{ Str::limit($t->content, 80) }}</td>
        <td>@if($t->is_featured)<span class="badge-st featured">Featured</span>@else<span class="text-muted-st">—</span>@endif</td>
        <td><span class="badge-st {{ $t->is_active ? "active" : "inactive" }}">{{ $t->is_active ? "Active" : "Hidden" }}</span></td>
        <td><div style="display:flex;gap:6px">
          <a href="{{ route("admin.testimonials.edit", $t) }}" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="{{ route("admin.testimonials.toggle", $t) }}" method="POST" style="display:inline">@csrf<button class="btn-st warning sm"><i class="fas fa-eye"></i></button></form>
          <form id="dt{{ $t->id }}" action="{{ route("admin.testimonials.destroy", $t) }}" method="POST" style="display:inline">@csrf @method("DELETE")<button type="button" onclick="confirmDelete('dt{{ $t->id }}')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection