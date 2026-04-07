@extends('admin.layouts.app')
@section('title', 'Why Us Points')
@section('content')
<div class="page-header"><h2>Why Us Points</h2><a href="{{ route('admin.why-us.create') }}" class="btn-st primary"><i class="fas fa-plus"></i> Add Point</a></div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Order</th><th>Title</th><th>Description</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($items as $item)
      <tr>
        <td class="text-muted-st">{{ $item->order }}</td>
        <td style="font-weight:600">{{ $item->title }}</td>
        <td class="text-muted-st">{{ Str::limit($item->description, 60) }}</td>
        <td><span class="badge-st {{ $item->is_active ? "active" : "inactive" }}">{{ $item->is_active ? "Active" : "Hidden" }}</span></td>
        <td><div style="display:flex;gap:6px">
          <a href="{{ route("admin.why-us.edit", $item) }}" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="{{ route("admin.why-us.toggle", $item) }}" method="POST" style="display:inline">@csrf<button class="btn-st warning sm"><i class="fas fa-eye"></i></button></form>
          <form id="dw{{ $item->id }}" action="{{ route("admin.why-us.destroy", $item) }}" method="POST" style="display:inline">@csrf @method("DELETE")<button type="button" onclick="confirmDelete('dw{{ $item->id }}')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection