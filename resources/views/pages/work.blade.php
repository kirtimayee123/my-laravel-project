@extends('layouts.app')
@section('title', 'Work')
@section('content')
<div class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="breadcrumb"><a href="{{ route('home') }}">Home</a> <i class="fas fa-chevron-right"></i> Work</div>
    <span class="section-label">Portfolio</span>
    <h1>Execution That <span style="color:var(--accent)">Speaks</span></h1>
    <p class="hero-sub" style="max-width:560px;color:#999;margin-top:16px">A selection of projects where we built brands, ran operations, and delivered results for clubs, venues, and sports businesses.</p>
  </div>
</div>

<section>
  <div class="container">
    @foreach($featured as $i => $project)
    <div class="row align-items-center g-5 mb-5 pb-5 {{ $i % 2 === 1 ? 'flex-lg-row-reverse' : '' }}" style="border-bottom:1px solid var(--dark-border)">
      <div class="col-lg-5 fade-up">
        @if($project->thumb_image)
          <img src="{{ asset('storage/'.$project->thumb_image) }}" alt="{{ $project->title }}" style="width:100%;height:280px;object-fit:cover;border-radius:var(--radius);border:1px solid var(--dark-border)">
        @else
          <div class="portfolio-thumb" style="height:280px;border-radius:var(--radius);border:1px solid var(--dark-border);font-size:4rem">{{ $project->thumb_text }}</div>
        @endif
      </div>
      <div class="col-lg-7 fade-up delay-2">
        <span class="badge{{ $project->badge_type === 'red' ? ' badge-red' : '' }} mb-3">{{ $project->badge }}</span>
        <h2 class="section-title">{{ $project->title }}</h2>
        <div class="divider"></div>
        @if($project->challenge)
        <p style="color:var(--muted);margin-bottom:16px"><strong style="color:var(--accent)">Challenge:</strong> {{ $project->challenge }}</p>
        @endif
        @if($project->tags->count())
        <div class="mb-4">
          <div style="font-family:var(--font-cond);font-size:0.78rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:12px">What We Did</div>
          <div class="d-flex flex-wrap gap-2">
            @foreach($project->tags as $tag)<span class="badge">{{ $tag->tag }}</span>@endforeach
          </div>
        </div>
        @endif
        @if($project->outcome)
        <div style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:var(--radius);padding:16px;border-left:3px solid var(--accent)">
          <div style="font-family:var(--font-cond);font-size:0.78rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--accent);margin-bottom:4px">Outcome</div>
          <p style="margin:0;font-size:0.9rem">{{ $project->outcome }}</p>
        </div>
        @endif
      </div>
    </div>
    @endforeach

    @if($more->count())
    <h3 class="mb-4 fade-up">More Projects</h3>
    <div class="row g-4">
      @foreach($more as $i => $project)
      <div class="col-md-6 col-lg-4 fade-up delay-{{ ($i % 3) + 1 }}">
        <div class="portfolio-card">
          @if($project->thumb_image)
            <img src="{{ asset('storage/'.$project->thumb_image) }}" alt="{{ $project->title }}" style="width:100%;height:200px;object-fit:cover">
          @else
            <div class="portfolio-thumb">{{ $project->thumb_text }}</div>
          @endif
          <div class="portfolio-info">
            <span class="badge{{ $project->badge_type === 'red' ? ' badge-red' : '' }} mb-2">{{ $project->badge }}</span>
            <h4>{{ $project->title }}</h4>
            <p>{{ $project->short_desc }}</p>
            @if($project->tags->count())
            <div class="d-flex flex-wrap gap-1">
              @foreach($project->tags->take(3) as $tag)<span class="badge" style="font-size:0.7rem">{{ $tag->tag }}</span>@endforeach
            </div>
            @endif
          </div>
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</section>

<section style="background:linear-gradient(135deg,rgba(0,229,255,0.06),rgba(255,61,0,0.04));border-top:1px solid var(--dark-border)">
  <div class="container text-center">
    <h2 class="mb-3">Want Results Like These?</h2>
    <p style="color:var(--muted);margin-bottom:32px">Let's talk about what we can build for your sports brand.</p>
    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg me-3">Get a Proposal</a>
    <a href="{{ route('services') }}" class="btn btn-outline btn-lg">Our Services</a>
  </div>
</section>
@endsection
