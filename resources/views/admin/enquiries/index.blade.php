@extends('admin.layouts.app')
@section('title', 'Enquiries')
@section('content')
<div class="page-header"><h2>Enquiries</h2></div>

<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
  <a href="{{ route('admin.enquiries.index') }}" class="btn-st {{ !request('status') ? 'primary' : 'secondary' }} sm">All ({{ $counts['all'] }})</a>
  <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="btn-st {{ request('status')=='new' ? 'primary' : 'secondary' }} sm">New ({{ $counts['new'] }})</a>
  <a href="{{ route('admin.enquiries.index', ['status' => 'in_progress']) }}" class="btn-st {{ request('status')=='in_progress' ? 'primary' : 'secondary' }} sm">In Progress ({{ $counts['in_progress'] }})</a>
  <a href="{{ route('admin.enquiries.index', ['status' => 'resolved']) }}" class="btn-st {{ request('status')=='resolved' ? 'primary' : 'secondary' }} sm">Resolved ({{ $counts['resolved'] }})</a>
  <a href="{{ route('admin.enquiries.index', ['status' => 'spam']) }}" class="btn-st {{ request('status')=='spam' ? 'primary' : 'secondary' }} sm">Spam ({{ $counts['spam'] }})</a>
</div>

<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Name</th><th>Contact</th><th>Service</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($enquiries as $e)
      <tr>
        <td><div style="font-weight:600">{{ $e->name }}</div></td>
        <td><div class="text-muted-st">{{ $e->email }}</div><div class="text-muted-st">{{ $e->phone }}</div></td>
        <td class="text-muted-st">{{ $e->service ?? "—" }}</td>
        <td><span class="badge-st {{ $e->status }}">{{ ucfirst(str_replace("_"," ",$e->status)) }}</span></td>
        <td class="text-muted-st">{{ $e->created_at->format("d M Y") }}</td>
        <td><div style="display:flex;gap:6px">
          <a href="{{ route("admin.enquiries.show", $e) }}" class="btn-st secondary sm">View</a>
          <form id="de{{ $e->id }}" action="{{ route("admin.enquiries.destroy", $e) }}" method="POST" style="display:inline">@csrf @method("DELETE")<button type="button" onclick="confirmDelete('de{{ $e->id }}')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      @endforeach
      @if($enquiries->isEmpty())<tr><td colspan="6" style="text-align:center;color:var(--muted);padding:32px">No enquiries found.</td></tr>@endif
    </tbody>
  </table>
  <div style="padding:16px 24px">{{ $enquiries->withQueryString()->links() }}</div>
</div>
@endsection