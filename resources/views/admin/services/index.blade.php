@extends('admin.layouts.app')
@section('title', 'Services')
@section('content')
<div class="page-header">
  <h2>Services</h2>
  <a href="{{ route('admin.services.create') }}" class="btn-st primary"><i class="fas fa-plus"></i> Add Service</a>
</div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Order</th><th>Icon</th><th>Title</th><th>Deliverables</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($services as $s)
      <tr>
        <td class="text-muted-st">{{ $s->order }}</td>
        <td style="font-size:1.4rem">{{ $s->icon }}</td>
        <td><div style="font-weight:600">{{ $s->title }}</div><div class="text-muted-st">{{ Str::limit($s->short_desc, 60) }}</div></td>
        <td><span class="badge-st new">{{ $s->deliverables_count }}</span></td>
        <td><span class="badge-st {{ $s->is_active ? "active" : "inactive" }}">{{ $s->is_active ? "Active" : "Hidden" }}</span></td>
        <td><div style="display:flex;gap:6px">
          <a href="{{ route("admin.services.edit", $s) }}" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="{{ route("admin.services.toggle", $s) }}" method="POST" style="display:inline">@csrf<button type="submit" class="btn-st warning sm"><i class="fas fa-{{ $s->is_active ? "eye-slash" : "eye" }}"></i></button></form>
          <form id="ds{{ $s->id }}" action="{{ route("admin.services.destroy", $s) }}" method="POST" style="display:inline">@csrf @method("DELETE")<button type="button" onclick="confirmDelete('ds{{ $s->id }}')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection