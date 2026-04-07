@extends('layouts.app')
@section('title', $settings['site_name'] ?? 'Slide Tackle')

@section('content')

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="container">
    <div class="row">
      <div class="col-lg-8">
        <div class="hero-content">
          <div class="hero-eyebrow">Sports Marketing & Management</div>
          <h1>{{ $settings['hero_headline'] ?? 'Sports Marketing & Management Built for Sports Brands' }}</h1>
          <p class="hero-sub">{{ $settings['hero_subtext'] ?? 'We help clubs, academies, leagues, and sports venues grow through content, strategy, partnerships, and execution.' }}</p>
          <div class="hero-btns">
            <a href="{{ route('contact') }}" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> Get a Proposal</a>
            <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '919999999999' }}" target="_blank" class="btn btn-whatsapp btn-lg"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="hero-scroll"><span>Scroll</span><i class="fas fa-chevron-down"></i></div>
</section>

<!-- TICKER -->
<div class="ticker-wrap">
  <div class="ticker-inner">
    @foreach($services as $s)<span class="ticker-item">{{ $s->title }}</span>@endforeach
    @foreach($services as $s)<span class="ticker-item">{{ $s->title }}</span>@endforeach
  </div>
</div>

<!-- WHAT WE DO -->
<section>
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="section-label">What We Do</span>
        <h2 class="section-title">Built for Elevating Sports Business</h2>
        <div class="divider"></div>
        <p class="lead mb-4">Slide Tackle operates at the intersection of sports marketing, media, and operations. From managing social media for clubs to building grassroots leagues and venue ecosystems, we deliver solutions that drive growth on and off the pitch.</p>
        <a href="{{ route('services') }}" class="btn btn-outline">Explore Services <i class="fas fa-arrow-right"></i></a>
      </div>
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-6 fade-up delay-1">
            <div class="stat-box"><div class="stat-number">{{ $settings['stat_projects'] ?? '50+' }}</div><div class="stat-label">Projects Executed</div></div>
          </div>
          <div class="col-6 fade-up delay-2">
            <div class="stat-box"><div class="stat-number">{{ $settings['stat_brands'] ?? '15+' }}</div><div class="stat-label">Sports Brands</div></div>
          </div>
          <div class="col-6 fade-up delay-3">
            <div class="stat-box"><div class="stat-number">{{ $settings['stat_verticals'] ?? '7' }}</div><div class="stat-label">Service Verticals</div></div>
          </div>
          <div class="col-6 fade-up delay-4">
            <div class="stat-box"><div class="stat-number">{{ $settings['stat_countries'] ?? '3+' }}</div><div class="stat-label">Countries Reached</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES SNAPSHOT -->
<section class="bg-dark">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Services</span>
      <h2 class="section-title">What We Deliver</h2>
      <div class="divider divider-center"></div>
    </div>
    <div class="row g-4">
      @foreach($services->take(6) as $i => $service)
      <div class="col-md-6 col-lg-4 fade-up delay-{{ ($i % 3) + 1 }}">
        <a href="{{ route('services') }}#{{ $service->slug }}" class="card p-4 d-block h-100">
          <div class="service-icon">{{ $service->icon }}</div>
          <h4>{{ $service->title }}</h4>
          <p class="mt-2" style="font-size:0.9rem;color:var(--muted)">{{ $service->short_desc }}</p>
        </a>
      </div>
      @endforeach
    </div>
    <div class="text-center mt-5">
      <a href="{{ route('services') }}" class="btn btn-outline">View All Services <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- FEATURED WORK -->
<section>
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Portfolio</span>
      <h2 class="section-title">Execution That Speaks</h2>
      <div class="divider divider-center"></div>
    </div>
    <div class="row g-4">
      @foreach($projects as $i => $project)
      <div class="col-md-6 col-lg-4 fade-up delay-{{ $i + 1 }}">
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
            <a href="{{ route('work') }}" class="btn btn-sm btn-outline">View Project</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    <div class="text-center mt-5">
      <a href="{{ route('work') }}" class="btn btn-primary">See All Projects <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- WHY SLIDE TACKLE -->
<section class="bg-dark">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5">
        <span class="section-label">Why Us</span>
        <h2 class="section-title">Why Clients Choose Us</h2>
        <div class="divider"></div>
        <p style="color:var(--muted)">We're not a generic digital agency. We live and breathe football and sports — and that shows in every campaign, deck, and strategy we build.</p>
      </div>
      <div class="col-lg-7">
        @foreach($whyUs as $i => $item)
        <div class="check-item fade-up delay-{{ $i + 1 }}">
          <div class="check-icon"><i class="fas fa-check"></i></div>
          <p><strong>{{ $item->title }}</strong>{{ $item->description ? ' — '.$item->description : '' }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<!-- HOW WE WORK -->
<section>
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Process</span>
      <h2 class="section-title">How We Work</h2>
      <div class="divider divider-center"></div>
    </div>
    <div class="row g-4">
      @foreach($process as $i => $step)
      <div class="col-md-6 col-lg-3 fade-up delay-{{ $i + 1 }}">
        <div class="process-step flex-column">
          <div class="step-number">{{ $step->step_number }}</div>
          <div class="step-content">
            <h4>{{ $step->title }}</h4>
            <p>{{ $step->description }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- SOCIAL PROOF -->
<section class="bg-dark">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Trusted By</span>
      <h2 class="section-title">Brands We've Worked With</h2>
      <div class="divider divider-center"></div>
    </div>
    <div class="row g-3 mb-5">
      @foreach($clients as $i => $client)
      <div class="col-6 col-md-4 col-lg-2 fade-up delay-{{ ($i % 5) + 1 }}">
        <div class="client-logo">
          @if($client->logo_image)
            <img src="{{ asset('storage/'.$client->logo_image) }}" alt="{{ $client->name }}" style="max-height:40px;filter:brightness(0) invert(1);opacity:0.6">
          @else
            <span>{{ $client->name }}</span>
          @endif
        </div>
      </div>
      @endforeach
    </div>
    <div class="row g-4">
      @foreach($testimonials->take(2) as $i => $t)
      <div class="col-md-6 fade-up delay-{{ $i + 2 }}">
        <div class="testimonial-card">
          <p class="testimonial-text">{{ $t->content }}</p>
          <div class="testimonial-author">— {{ $t->author }}{{ $t->role ? ', '.$t->role : '' }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- CTA BANNER -->
<section style="background:linear-gradient(135deg,rgba(0,229,255,0.06),rgba(255,61,0,0.04));border-top:1px solid var(--dark-border);border-bottom:1px solid var(--dark-border)">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-8">
        <h2 class="mb-2">Ready to Grow Your Sports Brand?</h2>
        <p style="color:var(--muted)">Let's build something that moves the needle — on and off the pitch.</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <div class="d-flex gap-3 justify-content-lg-end flex-wrap">
          <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">Get a Proposal</a>
          <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '919999999999' }}" target="_blank" class="btn btn-whatsapp btn-lg"><i class="fab fa-whatsapp"></i> Chat Now</a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
