@extends('layouts.app')
@section('title', $post->title)
@section('content')
<div class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="breadcrumb"><a href="{{ route('home') }}">Home</a> <i class="fas fa-chevron-right"></i> <a href="{{ route('insights') }}">Insights</a> <i class="fas fa-chevron-right"></i> Article</div>
    <span class="section-label">{{ $post->category }} · {{ $post->read_time }}</span>
    <h1 style="max-width:800px">{{ $post->title }}</h1>
  </div>
</div>

<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:var(--radius);padding:40px;position:relative;overflow:hidden">
          <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--accent),var(--accent2))"></div>
          @if($post->featured_image)
          <img src="{{ asset('storage/'.$post->featured_image) }}" alt="{{ $post->title }}" style="width:100%;border-radius:var(--radius);margin-bottom:32px">
          @endif
          <div style="color:var(--text);line-height:1.9;font-size:1.05rem">{!! $post->content !!}</div>
        </div>
        <div class="mt-5 text-center">
          <p style="color:var(--muted)">Want to grow your sports brand?</p>
          <a href="{{ route('contact') }}" class="btn btn-primary btn-lg me-3">Get a Proposal</a>
          <a href="{{ route('insights') }}" class="btn btn-outline btn-lg">More Insights</a>
        </div>
      </div>
    </div>

    @if($related->count())
    <div class="mt-5 pt-5" style="border-top:1px solid var(--dark-border)">
      <h3 class="mb-4">More Articles</h3>
      <div class="row g-4">
        @foreach($related as $p)
        <div class="col-md-4">
          <div class="blog-card h-100">
            <div class="blog-thumb" style="font-size:3rem">{{ $p->icon }}</div>
            <div class="blog-info">
              <div class="muted-text">{{ $p->category }} · {{ $p->read_time }}</div>
              <h4>{{ $p->title }}</h4>
              <a href="{{ route('post', $p->slug) }}" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endif
  </div>
</section>
@endsection
@push('styles')
<style>
  .col-lg-8 h2,h3 { font-size:1.6rem; margin:28px 0 12px; }
  .col-lg-8 p { margin-bottom:16px; }
  .col-lg-8 ul { padding-left:24px; margin-bottom:16px; }
  .col-lg-8 li { color:var(--text); margin-bottom:8px; }
</style>
@endpush
