@extends('admin.layouts.app')
@section('title', 'Team Members')
@section('content')
<div class="page-header"><h2>Team Members</h2><a href="{{ route('admin.team.create') }}" class="btn-st primary"><i class="fas fa-plus"></i> Add Member</a></div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Photo</th><th>Name</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($team as $m)
      <tr>
        <td>@if($m->photo)<img src="{{ asset('storage/'.$m->photo) }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:1px solid var(--dark-border)">@else<div style="width:40px;height:40px;border-radius:50%;background:rgba(0,229,255,0.1);display:flex;align-items:center;justify-content:center;color:var(--accent);font-size:1rem"><i class="fas fa-user"></i></div>@endif</td>
        <td style="font-weight:600">{{ $m->name }}</td>
        <td class="text-muted-st">{{ $m->role }}</td>
        <td><span class="badge-st {{ $m->is_active ? "active" : "inactive" }}">{{ $m->is_active ? "Active" : "Hidden" }}</span></td>
        <td><div style="display:flex;gap:6px">
          <a href="{{ route("admin.team.edit", $m) }}" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="{{ route("admin.team.toggle", $m) }}" method="POST" style="display:inline">@csrf<button class="btn-st warning sm"><i class="fas fa-eye"></i></button></form>
          <form id="dtm{{ $m->id }}" action="{{ route("admin.team.destroy", $m) }}" method="POST" style="display:inline">@csrf @method("DELETE")<button type="button" onclick="confirmDelete('dtm{{ $m->id }}')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection