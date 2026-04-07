@extends('admin.layouts.app')
@section('title', 'Site Settings')
@section('content')
<div class="page-header"><h2>Site Settings</h2></div>

<form action="{{ route('admin.settings.update') }}" method="POST">
@csrf
<div class="row g-3">

  <!-- General -->
  <div class="col-12">
    <div class="st-card">
      <div class="st-card-header"><h3>General</h3></div>
      <div class="st-card-body">
        <div class="row g-3">
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Site Name</label><input type="text" name="site_name" class="form-control-st" value="{{ $settings['site_name'] ?? '' }}"></div></div>
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Meta Description</label><input type="text" name="meta_description" class="form-control-st" value="{{ $settings['meta_description'] ?? '' }}"></div></div>
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">WhatsApp Number (with country code, no +)</label><input type="text" name="whatsapp_number" class="form-control-st" value="{{ $settings['whatsapp_number'] ?? '' }}" placeholder="919999999999"></div></div>
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Email Address</label><input type="email" name="email" class="form-control-st" value="{{ $settings['email'] ?? '' }}"></div></div>
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Location</label><input type="text" name="location" class="form-control-st" value="{{ $settings['location'] ?? '' }}"></div></div>
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Footer Tagline</label><input type="text" name="footer_tagline" class="form-control-st" value="{{ $settings['footer_tagline'] ?? '' }}"></div></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Hero Section -->
  <div class="col-12">
    <div class="st-card">
      <div class="st-card-header"><h3>Homepage Hero Section</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Hero Headline</label><input type="text" name="hero_headline" class="form-control-st" value="{{ $settings['hero_headline'] ?? '' }}"></div>
        <div class="form-group"><label class="form-label-st">Hero Subtext</label><textarea name="hero_subtext" class="form-control-st" rows="2">{{ $settings['hero_subtext'] ?? '' }}</textarea></div>
      </div>
    </div>
  </div>

  <!-- Stats -->
  <div class="col-12">
    <div class="st-card">
      <div class="st-card-header"><h3>Homepage Stats</h3></div>
      <div class="st-card-body">
        <div class="row g-3">
          <div class="col-md-3"><div class="form-group"><label class="form-label-st">Projects Executed</label><input type="text" name="stat_projects" class="form-control-st" value="{{ $settings['stat_projects'] ?? '50+' }}"></div></div>
          <div class="col-md-3"><div class="form-group"><label class="form-label-st">Sports Brands</label><input type="text" name="stat_brands" class="form-control-st" value="{{ $settings['stat_brands'] ?? '15+' }}"></div></div>
          <div class="col-md-3"><div class="form-group"><label class="form-label-st">Service Verticals</label><input type="text" name="stat_verticals" class="form-control-st" value="{{ $settings['stat_verticals'] ?? '7' }}"></div></div>
          <div class="col-md-3"><div class="form-group"><label class="form-label-st">Countries Reached</label><input type="text" name="stat_countries" class="form-control-st" value="{{ $settings['stat_countries'] ?? '3+' }}"></div></div>
        </div>
      </div>
    </div>
  </div>

  <!-- About Page -->
  <div class="col-12">
    <div class="st-card">
      <div class="st-card-header"><h3>About Page</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">About Headline</label><input type="text" name="about_headline" class="form-control-st" value="{{ $settings['about_headline'] ?? '' }}"></div>
        <div class="form-group"><label class="form-label-st">About Intro Paragraph</label><textarea name="about_intro" class="form-control-st" rows="3">{{ $settings['about_intro'] ?? '' }}</textarea></div>
        <div class="form-group"><label class="form-label-st">Vision Statement (shown in quote box)</label><textarea name="about_vision" class="form-control-st" rows="2">{{ $settings['about_vision'] ?? '' }}</textarea></div>
      </div>
    </div>
  </div>

  <!-- Social Media -->
  <div class="col-12">
    <div class="st-card">
      <div class="st-card-header"><h3>Social Media Links</h3></div>
      <div class="st-card-body">
        <div class="row g-3">
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Instagram URL</label><input type="url" name="instagram_url" class="form-control-st" value="{{ $settings['instagram_url'] ?? '#' }}"></div></div>
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Facebook URL</label><input type="url" name="facebook_url" class="form-control-st" value="{{ $settings['facebook_url'] ?? '#' }}"></div></div>
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">LinkedIn URL</label><input type="url" name="linkedin_url" class="form-control-st" value="{{ $settings['linkedin_url'] ?? '#' }}"></div></div>
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">YouTube URL</label><input type="url" name="youtube_url" class="form-control-st" value="{{ $settings['youtube_url'] ?? '#' }}"></div></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <button type="submit" class="btn-st primary" style="padding:14px 40px;font-size:0.95rem"><i class="fas fa-save"></i> Save All Settings</button>
  </div>
</div>
</form>

<hr class="divider-h" style="margin:32px 0">

<!-- Change Password -->
<div class="st-card">
  <div class="st-card-header"><h3>Change Admin Password</h3></div>
  <div class="st-card-body">
    <form action="{{ route('admin.settings.password') }}" method="POST">
      @csrf
      <div class="row g-3 align-items-end">
        <div class="col-md-4"><div class="form-group mb-0"><label class="form-label-st">Current Password</label><input type="password" name="current_password" class="form-control-st" required></div></div>
        <div class="col-md-4"><div class="form-group mb-0"><label class="form-label-st">New Password</label><input type="password" name="new_password" class="form-control-st" required minlength="6"></div></div>
        <div class="col-md-4"><div class="form-group mb-0"><label class="form-label-st">Confirm New Password</label><input type="password" name="new_password_confirmation" class="form-control-st" required></div></div>
        <div class="col-12"><button type="submit" class="btn-st warning"><i class="fas fa-key"></i> Change Password</button></div>
      </div>
    </form>
  </div>
</div>
@endsection