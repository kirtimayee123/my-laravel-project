<?php $__env->startSection('title', 'Services'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="breadcrumb"><a href="<?php echo e(route('home')); ?>">Home</a> <i class="fas fa-chevron-right"></i> Services</div>
    <span class="section-label">What We Offer</span>
    <h1>Services Built for <span style="color:var(--accent)">Sports</span></h1>
    <p class="hero-sub" style="max-width:560px;color:#999;margin-top:16px">End-to-end solutions for clubs, academies, leagues, and venues. We handle the strategy, content, and execution — you focus on the game.</p>
  </div>
</div>

<?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<section id="<?php echo e($service->slug); ?>" class="<?php echo e($i % 2 === 1 ? 'bg-dark' : ''); ?>">
  <div class="container">
    <div class="row align-items-center g-5 <?php echo e($i % 2 === 1 ? 'flex-lg-row-reverse' : ''); ?>">
      <div class="col-lg-5 fade-up">
        <div class="service-icon" style="width:64px;height:64px;font-size:1.8rem;margin-bottom:20px"><?php echo e($service->icon); ?></div>
        <span class="section-label">Service 0<?php echo e($i + 1); ?></span>
        <h2 class="section-title"><?php echo e($service->title); ?></h2>
        <div class="divider"></div>
        <p style="color:var(--muted)"><?php echo e($service->full_desc); ?></p>
        <?php if($service->for_whom): ?>
        <p class="mt-3" style="color:var(--muted)"><strong style="color:var(--white)">For:</strong> <?php echo e($service->for_whom); ?></p>
        <?php endif; ?>
        <a href="<?php echo e(route('contact')); ?>" class="btn btn-primary mt-4">Get Started</a>
      </div>
      <div class="col-lg-7 fade-up delay-2">
        <div class="row g-3">
          <?php $__currentLoopData = $service->deliverables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="col-<?php echo e($service->deliverables->count() > 2 && $loop->last ? '12' : '6'); ?>">
            <div class="card p-3">
              <div style="font-size:0.7rem;font-family:var(--font-cond);letter-spacing:0.12em;text-transform:uppercase;color:var(--accent);margin-bottom:6px">Deliverable</div>
              <h4 style="font-size:1rem"><?php echo e($d->title); ?></h4>
              <?php if($d->description): ?><p style="font-size:0.85rem;color:var(--muted);margin:0"><?php echo e($d->description); ?></p><?php endif; ?>
            </div>
          </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<section style="background:linear-gradient(135deg,rgba(0,229,255,0.06),rgba(255,61,0,0.04));border-top:1px solid var(--dark-border)">
  <div class="container text-center">
    <h2 class="mb-3">Get a Custom Plan for Your Club / Venue</h2>
    <p style="color:var(--muted);margin-bottom:32px">Tell us what you need and we'll put together a tailored proposal within 48 hours.</p>
    <a href="<?php echo e(route('contact')); ?>" class="btn btn-primary btn-lg me-3">Get a Proposal</a>
    <a href="https://wa.me/<?php echo e($settings['whatsapp_number'] ?? '919999999999'); ?>" target="_blank" class="btn btn-whatsapp btn-lg"><i class="fab fa-whatsapp"></i> Chat Now</a>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/pages/services.blade.php ENDPATH**/ ?>