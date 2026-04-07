@extends('layouts.app')
@section('title', 'Insights')
@section('content')
<div class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="breadcrumb"><a href="{{ route('home') }}">Home</a> <i class="fas fa-chevron-right"></i> Insights</div>
    <span class="section-label">Blog &amp; Resources</span>
    <h1>Sports Business <span style="color:var(--accent)">Insights</span></h1>
    <p class="hero-sub" style="max-width:560px;color:#999;margin-top:16px">Practical perspectives on sports marketing, club management, and building sustainable sports businesses in India.</p>
  </div>
</div>

<section>
  <div class="container">
    @if($featured)
    <div class="row g-5 mb-5 pb-5" style="border-bottom:1px solid var(--dark-border)">
      <div class="col-lg-6 fade-up">
        <div class="blog-thumb" style="height:300px;border-radius:var(--radius);border:1px solid var(--dark-border);font-size:4rem">
          @if($featured->featured_image)
            <img src="{{ asset('storage/'.$featured->featured_image) }}" alt="{{ $featured->title }}" style="width:100%;height:100%;object-fit:cover;border-radius:var(--radius)">
          @else
            {{ $featured->icon }}
          @endif
        </div>
      </div>
      <div class="col-lg-6 fade-up delay-2" style="display:flex;flex-direction:column;justify-content:center">
        <span class="badge badge-red mb-3">Featured</span>
        <div class="muted-text mb-2">{{ $featured->category }} · {{ $featured->read_time }}</div>
        <h2 class="section-title" style="font-size:clamp(1.5rem,3vw,2.5rem)">{{ $featured->title }}</h2>
        <div class="divider"></div>
        <p style="color:var(--muted)">{{ $featured->excerpt }}</p>
        <a href="{{ route('post', $featured->slug) }}" class="btn btn-primary mt-4">Read Article <i class="fas fa-arrow-right"></i></a>
      </div>
    </div>
    @endif

    <div class="row g-4">
      @foreach($posts as $i => $post)
      <div class="col-md-6 col-lg-4 fade-up delay-{{ ($i%3)+1 }}">
        <div class="blog-card h-100">
          <div class="blog-thumb" style="font-size:3rem">
            @if($post->featured_image)
              <img src="{{ asset('storage/'.$post->featured_image) }}" alt="{{ $post->title }}" style="width:100%;height:180px;object-fit:cover">
            @else
              {{ $post->icon }}
            @endif
          </div>
          <div class="blog-info">
            <div class="muted-text">{{ $post->category }} · {{ $post->read_time }}</div>
            <h4>{{ $post->title }}</h4>
            <p>{{ Str::limit($post->excerpt, 120) }}</p>
            <a href="{{ route('post', $post->slug) }}" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endsection
