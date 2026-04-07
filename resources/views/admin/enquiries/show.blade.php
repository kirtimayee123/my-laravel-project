@extends('admin.layouts.app')
@section('title', 'Enquiry Detail')
@section('content')
<div class="page-header">
  <h2>Enquiry from {{ $enquiry->name }}</h2>
  <a href="{{ route('admin.enquiries.index') }}" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card mb-3">
      <div class="st-card-header"><h3>Message</h3></div>
      <div class="st-card-body">
        <p style="color:var(--white);line-height:1.8;font-size:0.95rem">{{ $enquiry->message ?? "No message provided." }}</p>
      </div>
    </div>
    <div class="st-card">
      <div class="st-card-header"><h3>Update Status</h3></div>
      <div class="st-card-body">
        <form action="{{ route('admin.enquiries.status', $enquiry) }}" method="POST">@csrf
          <div class="row g-3 align-items-end">
            <div class="col-md-4"><div class="form-group mb-0"><label class="form-label-st">Status</label><select name="status" class="form-control-st"><option value="new" {{ $enquiry->status==="new"?"selected":"" }}>New</option><option value="in_progress" {{ $enquiry->status==="in_progress"?"selected":"" }}>In Progress</option><option value="resolved" {{ $enquiry->status==="resolved"?"selected":"" }}>Resolved</option><option value="spam" {{ $enquiry->status==="spam"?"selected":"" }}>Spam</option></select></div></div>
            <div class="col-md-6"><div class="form-group mb-0"><label class="form-label-st">Admin Notes</label><input type="text" name="admin_notes" class="form-control-st" value="{{ $enquiry->admin_notes }}" placeholder="Internal notes..."></div></div>
            <div class="col-md-2"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center">Save</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Contact Info</h3></div>
      <div class="st-card-body">
        <div style="margin-bottom:14px"><div class="text-muted-st" style="margin-bottom:3px">Name</div><div style="font-weight:600">{{ $enquiry->name }}</div></div>
        <div style="margin-bottom:14px"><div class="text-muted-st" style="margin-bottom:3px">Email</div><a href="mailto:{{ $enquiry->email }}" style="color:var(--accent)">{{ $enquiry->email }}</a></div>
        <div style="margin-bottom:14px"><div class="text-muted-st" style="margin-bottom:3px">Phone</div><div>{{ $enquiry->phone ?? "—" }}</div></div>
        <div style="margin-bottom:14px"><div class="text-muted-st" style="margin-bottom:3px">Service Requested</div><div>{{ $enquiry->service ?? "—" }}</div></div>
        <div style="margin-bottom:14px"><div class="text-muted-st" style="margin-bottom:3px">Status</div><span class="badge-st {{ $enquiry->status }}">{{ ucfirst(str_replace("_"," ",$enquiry->status)) }}</span></div>
        <div><div class="text-muted-st" style="margin-bottom:3px">Received</div><div>{{ $enquiry->created_at->format("d M Y, h:i A") }}</div></div>
        <hr class="divider-h">
        <a href="mailto:{{ $enquiry->email }}" class="btn-st primary" style="width:100%;justify-content:center;margin-bottom:8px"><i class="fas fa-envelope"></i> Reply via Email</a>
        @if($enquiry->phone)<a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $enquiry->phone) }}" target="_blank" class="btn-st secondary" style="width:100%;justify-content:center"><i class="fab fa-whatsapp"></i> WhatsApp</a>@endif
      </div>
    </div>
  </div>
</div>
@endsection