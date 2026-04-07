@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card cyan">
      <div class="stat-number" style="color:var(--accent)">{{ $stats['services'] }}</div>
      <div class="stat-label">Services</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card red">
      <div class="stat-number" style="color:var(--accent2)">{{ $stats['projects'] }}</div>
      <div class="stat-label">Projects</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card green">
      <div class="stat-number" style="color:var(--success)">{{ $stats['clients'] }}</div>
      <div class="stat-label">Clients</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card yellow">
      <div class="stat-number" style="color:var(--warning)">{{ $stats['new_enquiries'] }}</div>
      <div class="stat-label">New Enquiries</div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="stat-card cyan"><div class="stat-number" style="color:var(--accent)">{{ $stats['posts'] }}</div><div class="stat-label">Blog Posts</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat-card red"><div class="stat-number" style="color:var(--accent2)">{{ $stats['testimonials'] }}</div><div class="stat-label">Testimonials</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat-card green"><div class="stat-number" style="color:var(--success)">{{ $stats['enquiries'] }}</div><div class="stat-label">Total Enquiries</div></div></div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card">
      <div class="st-card-header">
        <h3>Recent Enquiries</h3>
        <a href="{{ route('admin.enquiries.index') }}" class="btn-st secondary sm">View All</a>
      </div>
      <table class="st-table">
        <thead><tr><th>Name</th><th>Service</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
          @foreach($recent_enquiries as $e)
          <tr>
            <td>
              <div style="font-weight:600">{{ $e->name }}</div>
              <div class="text-muted-st">{{ $e->email }}</div>
            </td>
            <td><span class="text-muted-st">{{ $e->service ?? '—' }}</span></td>
            <td>
              <span class="badge-st {{ $e->status === 'new' ? 'new' : ($e->status === 'in_progress' ? 'progress' : ($e->status === 'resolved' ? 'resolved' : 'spam')) }}">{{ ucfirst(str_replace('_',' ',$e->status)) }}</span>
            </td>
            <td class="text-muted-st">{{ $e->created_at->format('d M Y') }}</td>
            <td><a href="{{ route('admin.enquiries.show', $e) }}" class="btn-st secondary sm">View</a></td>
          </tr>
          @endforeach
          @if($recent_enquiries->isEmpty())
          <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:32px">No enquiries yet.</td></tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card h-100">
      <div class="st-card-header"><h3>Quick Actions</h3></div>
      <div class="st-card-body" style="display:flex;flex-direction:column;gap:12px">
        <a href="{{ route('admin.services.create') }}" class="btn-st primary" style="justify-content:center"><i class="fas fa-plus"></i> Add Service</a>
        <a href="{{ route('admin.projects.create') }}" class="btn-st primary" style="justify-content:center"><i class="fas fa-plus"></i> Add Project</a>
        <a href="{{ route('admin.posts.create') }}" class="btn-st primary" style="justify-content:center"><i class="fas fa-plus"></i> New Blog Post</a>
        <a href="{{ route('admin.clients.create') }}" class="btn-st secondary" style="justify-content:center"><i class="fas fa-plus"></i> Add Client</a>
        <a href="{{ route('admin.testimonials.create') }}" class="btn-st secondary" style="justify-content:center"><i class="fas fa-plus"></i> Add Testimonial</a>
        <hr class="divider-h">
        <a href="{{ route('admin.settings') }}" class="btn-st secondary" style="justify-content:center"><i class="fas fa-cog"></i> Site Settings</a>
        <a href="{{ route('home') }}" target="_blank" class="btn-st secondary" style="justify-content:center"><i class="fas fa-external-link-alt"></i> View Website</a>
      </div>
    </div>
  </div>
</div>
@endsection
