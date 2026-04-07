@extends('layouts.app')
@section('title', 'Clients')
@section('content')
<div class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="breadcrumb"><a href="{{ route('home') }}">Home</a> <i class="fas fa-chevron-right"></i> Clients</div>
    <span class="section-label">Our Network</span>
    <h1>Trusted by Growing <span style="color:var(--accent)">Sports Brands</span></h1>
    <p class="hero-sub" style="max-width:560px;color:#999;margin-top:16px">Clubs, academies, venues, and events that chose Slide Tackle to help them grow.</p>
  </div>
</div>

<section>
  <div class="container">
    @if($clubs->count())
    <div class="text-center mb-5"><span class="section-label">Clubs</span><h2 class="section-title">Football Clubs</h2><div class="divider divider-center"></div></div>
    <div class="row g-4 mb-5">
      @foreach($clubs as $i => $client)
      <div class="col-6 col-md-4 col-lg-3 fade-up delay-{{ ($i%4)+1 }}">
        <div class="client-logo"><div>
          @if($client->logo_image)<img src="{{ asset('storage/'.$client->logo_image) }}" alt="{{ $client->name }}" style="max-height:40px;margin-bottom:8px;filter:brightness(0)invert(1);opacity:0.6">
          @else<div style="font-size:2rem;margin-bottom:8px;text-align:center">{{ $client->icon }}</div>@endif
          <span>{{ $client->name }}</span>
        </div></div>
      </div>
      @endforeach
    </div>
    @endif

    @if($leagues->count())
    <div class="text-center mb-5"><span class="section-label">Leagues</span><h2 class="section-title">Leagues &amp; Events</h2><div class="divider divider-center"></div></div>
    <div class="row g-4 mb-5">
      @foreach($leagues as $i => $client)
      <div class="col-6 col-md-4 col-lg-3 fade-up delay-{{ ($i%4)+1 }}">
        <div class="client-logo"><div>
          @if($client->logo_image)<img src="{{ asset('storage/'.$client->logo_image) }}" alt="{{ $client->name }}" style="max-height:40px;margin-bottom:8px;filter:brightness(0)invert(1);opacity:0.6">
          @else<div style="font-size:2rem;margin-bottom:8px;text-align:center">{{ $client->icon }}</div>@endif
          <span>{{ $client->name }}</span>
        </div></div>
      </div>
      @endforeach
    </div>
    @endif

    @if($venues->count())
    <div class="text-center mb-5"><span class="section-label">Venues</span><h2 class="section-title">Sports Venues &amp; Arenas</h2><div class="divider divider-center"></div></div>
    <div class="row g-4 mb-5">
      @foreach($venues as $i => $client)
      <div class="col-6 col-md-4 col-lg-3 fade-up delay-{{ ($i%4)+1 }}">
        <div class="client-logo"><div>
          @if($client->logo_image)<img src="{{ asset('storage/'.$client->logo_image) }}" alt="{{ $client->name }}" style="max-height:40px;margin-bottom:8px;filter:brightness(0)invert(1);opacity:0.6">
          @else<div style="font-size:2rem;margin-bottom:8px;text-align:center">{{ $client->icon }}</div>@endif
          <span>{{ $client->name }}</span>
        </div></div>
      </div>
      @endforeach
    </div>
    @endif

    @if($international->count())
    <div class="text-center mb-5"><span class="section-label">International</span><h2 class="section-title">International Partners</h2><div class="divider divider-center"></div></div>
    <div class="row g-4 mb-5">
      @foreach($international as $i => $client)
      <div class="col-6 col-md-4 col-lg-3 fade-up delay-{{ ($i%4)+1 }}">
        <div class="client-logo"><div>
          @if($client->logo_image)<img src="{{ asset('storage/'.$client->logo_image) }}" alt="{{ $client->name }}" style="max-height:40px;margin-bottom:8px">
          @else<div style="font-size:2rem;margin-bottom:8px;text-align:center">{{ $client->icon }}</div>@endif
          <span>{{ $client->name }}</span>
        </div></div>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</section>

@if($testimonials->count())
<section class="bg-dark">
  <div class="container">
    <div class="text-center mb-5"><span class="section-label">What They Say</span><h2 class="section-title">Client Testimonials</h2><div class="divider divider-center"></div></div>
    <div class="row g-4">
      @foreach($testimonials as $i => $t)
      <div class="col-md-6 fade-up delay-{{ ($i%3)+1 }}">
        <div class="testimonial-card h-100">
          <p class="testimonial-text">{{ $t->content }}</p>
          <div class="testimonial-author">— {{ $t->author }}{{ $t->role ? ', '.$t->role : '' }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif
@endsection
