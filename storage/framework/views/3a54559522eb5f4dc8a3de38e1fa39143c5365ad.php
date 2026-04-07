<?php $__env->startSection('title', 'About'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="breadcrumb"><a href="<?php echo e(route('home')); ?>">Home</a> <i class="fas fa-chevron-right"></i> About</div>
    <span class="section-label">Our Story</span>
    <h1><?php echo e($settings['about_headline'] ?? 'Built from Within the Game'); ?></h1>
  </div>
</div>

<section>
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 fade-up">
        <span class="section-label">Who We Are</span>
        <h2 class="section-title">Created to Fill a Real Gap</h2>
        <div class="divider"></div>
        <p class="lead mb-4"><?php echo e($settings['about_intro'] ?? ''); ?></p>
        <p style="color:var(--muted)">We have seen talented clubs with no online presence, academies that cannot attract sponsors, and venues that do not know how to build sustainable revenue. Slide Tackle exists to fix that — with practical, researched, and execution-first solutions.</p>
      </div>
      <div class="col-lg-6 fade-up delay-2">
        <div style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:var(--radius);padding:40px;position:relative;overflow:hidden">
          <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--accent),var(--accent2))"></div>
          <p style="font-family:var(--font-cond);font-size:1.3rem;font-weight:600;letter-spacing:0.04em;color:var(--white);line-height:1.6;position:relative">"<?php echo e($settings['about_vision'] ?? ''); ?>"</p>
          <div class="mt-4" style="font-family:var(--font-cond);font-size:0.8rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--accent)">— Our Vision</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bg-dark">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Our Beliefs</span>
      <h2 class="section-title">What We Believe</h2>
      <div class="divider divider-center"></div>
    </div>
    <div class="row g-4 justify-content-center">
      <div class="col-md-4 fade-up delay-1"><div class="card p-4 h-100 text-center"><div style="font-size:2.5rem;margin-bottom:16px">🏗️</div><h4>Sports Businesses Need Structure</h4><p style="font-size:0.9rem;color:var(--muted);margin-top:8px">A great team without systems stays small. We build the infrastructure that lets sports organizations scale with intent.</p></div></div>
      <div class="col-md-4 fade-up delay-2"><div class="card p-4 h-100 text-center"><div style="font-size:2.5rem;margin-bottom:16px">📈</div><h4>Content Must Drive Growth</h4><p style="font-size:0.9rem;color:var(--muted);margin-top:8px">In today's world, visibility is currency. Strategic content builds audiences, attracts sponsors, and creates real commercial value.</p></div></div>
      <div class="col-md-4 fade-up delay-3"><div class="card p-4 h-100 text-center"><div style="font-size:2.5rem;margin-bottom:16px">🌱</div><h4>Grassroots &amp; Pro Must Connect</h4><p style="font-size:0.9rem;color:var(--muted);margin-top:8px">The gap between grassroots football and professional sports is a bridge we want to help build, one club at a time.</p></div></div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5">
        <span class="section-label">Track Record</span>
        <h2 class="section-title">Our Experience</h2>
        <div class="divider"></div>
        <p style="color:var(--muted)">We have worked across the full spectrum of Indian football — from grassroots academies to national-level clubs, multi-venue operators to international tie-ups.</p>
        <div class="mt-4">
          <?php $__currentLoopData = $whyUs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="check-item"><div class="check-icon"><i class="fas fa-check"></i></div><p><?php echo e($item->title); ?></p></div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="row g-3">
          <div class="col-6 fade-up delay-1"><div class="stat-box"><div class="stat-number">6+</div><div class="stat-label">Clubs &amp; Academies</div></div></div>
          <div class="col-6 fade-up delay-2"><div class="stat-box"><div class="stat-number">4+</div><div class="stat-label">Tournaments Run</div></div></div>
          <div class="col-6 fade-up delay-3"><div class="stat-box"><div class="stat-number">3+</div><div class="stat-label">Venues Managed</div></div></div>
          <div class="col-6 fade-up delay-4"><div class="stat-box"><div class="stat-number">2+</div><div class="stat-label">International Tie-Ups</div></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section style="background:linear-gradient(135deg,rgba(0,229,255,0.06),rgba(255,61,0,0.04));border-top:1px solid var(--dark-border);border-bottom:1px solid var(--dark-border)">
  <div class="container text-center">
    <h2 class="mb-3">Want to Be Part of What We Are Building?</h2>
    <p style="color:var(--muted);margin-bottom:32px">Let us talk about how we can grow your sports brand together.</p>
    <a href="<?php echo e(route('contact')); ?>" class="btn btn-primary btn-lg me-3">Get a Proposal</a>
    <a href="<?php echo e(route('services')); ?>" class="btn btn-outline btn-lg">Our Services</a>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/pages/about.blade.php ENDPATH**/ ?>