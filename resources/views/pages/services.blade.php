@extends('layouts.app')
@section('title', 'Services')
@section('content')
<div class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="breadcrumb"><a href="{{ route('home') }}">Home</a> <i class="fas fa-chevron-right"></i> Services</div>
    <span class="section-label">What We Offer</span>
    <h1>Services Built for <span style="color:var(--accent)">Sports</span></h1>
    <p class="hero-sub" style="max-width:560px;color:#999;margin-top:16px">End-to-end solutions for clubs, academies, leagues, and venues. We handle the strategy, content, and execution — you focus on the game.</p>
  </div>
</div>

@foreach($services as $i => $service)
<section id="{{ $service->slug }}" class="{{ $i % 2 === 1 ? 'bg-dark' : '' }}">
  <div class="container">
    <div class="row align-items-center g-5 {{ $i % 2 === 1 ? 'flex-lg-row-reverse' : '' }}">
      <div class="col-lg-5 fade-up">
        <div class="service-icon" style="width:64px;height:64px;font-size:1.8rem;margin-bottom:20px">{{ $service->icon }}</div>
        <span class="section-label">Service 0{{ $i + 1 }}</span>
        <h2 class="section-title">{{ $service->title }}</h2>
        <div class="divider"></div>
        <p style="color:var(--muted)">{{ $service->full_desc }}</p>
        @if($service->for_whom)
        <p class="mt-3" style="color:var(--muted)"><strong style="color:var(--white)">For:</strong> {{ $service->for_whom }}</p>
        @endif
        <a href="{{ route('contact') }}" class="btn btn-primary mt-4">Get Started</a>
      </div>
      <div class="col-lg-7 fade-up delay-2">
        <div class="row g-3">
          @foreach($service->deliverables as $d)
          <div class="col-{{ $service->deliverables->count() > 2 && $loop->last ? '12' : '6' }}">
            <div class="card p-3">
              <div style="font-size:0.7rem;font-family:var(--font-cond);letter-spacing:0.12em;text-transform:uppercase;color:var(--accent);margin-bottom:6px">Deliverable</div>
              <h4 style="font-size:1rem">{{ $d->title }}</h4>
              @if($d->description)<p style="font-size:0.85rem;color:var(--muted);margin:0">{{ $d->description }}</p>@endif
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
@endforeach

<section style="background:linear-gradient(135deg,rgba(0,229,255,0.06),rgba(255,61,0,0.04));border-top:1px solid var(--dark-border)">
  <div class="container text-center">
    <h2 class="mb-3">Get a Custom Plan for Your Club / Venue</h2>
    <p style="color:var(--muted);margin-bottom:32px">Tell us what you need and we'll put together a tailored proposal within 48 hours.</p>
    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg me-3">Get a Proposal</a>
    <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '919999999999' }}" target="_blank" class="btn btn-whatsapp btn-lg"><i class="fab fa-whatsapp"></i> Chat Now</a>
  </div>
</section>
@endsection
