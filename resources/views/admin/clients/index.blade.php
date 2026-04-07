@extends('admin.layouts.app')
@section('title', 'Clients')
@section('content')
<div class="page-header"><h2>Clients</h2><a href="{{ route('admin.clients.create') }}" class="btn-st primary"><i class="fas fa-plus"></i> Add Client</a></div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Icon</th><th>Name</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($clients as $c)
      <tr>
        <td style="font-size:1.4rem">{{ $c->icon }}</td>
        <td><div style="font-weight:600">{{ $c->name }}</div></td>
        <td><span class="badge-st new">{{ ucfirst($c->category) }}</span></td>
        <td><span class="badge-st {{ $c->is_active ? "active" : "inactive" }}">{{ $c->is_active ? "Active" : "Hidden" }}</span></td>
        <td><div style="display:flex;gap:6px">
          <a href="{{ route("admin.clients.edit", $c) }}" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="{{ route("admin.clients.toggle", $c) }}" method="POST" style="display:inline">@csrf<button class="btn-st warning sm"><i class="fas fa-eye"></i></button></form>
          <form id="dc{{ $c->id }}" action="{{ route("admin.clients.destroy", $c) }}" method="POST" style="display:inline">@csrf @method("DELETE")<button type="button" onclick="confirmDelete('dc{{ $c->id }}')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection