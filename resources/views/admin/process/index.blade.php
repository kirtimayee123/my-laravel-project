@extends('admin.layouts.app')
@section('title', 'Process Steps')
@section('content')
<div class="page-header"><h2>Process Steps</h2><a href="{{ route('admin.process.create') }}" class="btn-st primary"><i class="fas fa-plus"></i> Add Step</a></div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Step #</th><th>Title</th><th>Description</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($steps as $step)
      <tr>
        <td><span style="font-family:'Bebas Neue',sans-serif;font-size:1.4rem;color:var(--accent)">{{ $step->step_number }}</span></td>
        <td style="font-weight:600">{{ $step->title }}</td>
        <td class="text-muted-st">{{ Str::limit($step->description, 60) }}</td>
        <td><span class="badge-st {{ $step->is_active ? "active" : "inactive" }}">{{ $step->is_active ? "Active" : "Hidden" }}</span></td>
        <td><div style="display:flex;gap:6px">
          <a href="{{ route("admin.process.edit", $step) }}" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="{{ route("admin.process.toggle", $step) }}" method="POST" style="display:inline">@csrf<button class="btn-st warning sm"><i class="fas fa-eye"></i></button></form>
          <form id="dpr{{ $step->id }}" action="{{ route("admin.process.destroy", $step) }}" method="POST" style="display:inline">@csrf @method("DELETE")<button type="button" onclick="confirmDelete('dpr{{ $step->id }}')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection