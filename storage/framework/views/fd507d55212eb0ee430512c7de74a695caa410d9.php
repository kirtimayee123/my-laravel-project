<?php $__env->startSection('title', 'Clients'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="breadcrumb"><a href="<?php echo e(route('home')); ?>">Home</a> <i class="fas fa-chevron-right"></i> Clients</div>
    <span class="section-label">Our Network</span>
    <h1>Trusted by Growing <span style="color:var(--accent)">Sports Brands</span></h1>
    <p class="hero-sub" style="max-width:560px;color:#999;margin-top:16px">Clubs, academies, venues, and events that chose Slide Tackle to help them grow.</p>
  </div>
</div>

<section>
  <div class="container">
    <?php if($clubs->count()): ?>
    <div class="text-center mb-5"><span class="section-label">Clubs</span><h2 class="section-title">Football Clubs</h2><div class="divider divider-center"></div></div>
    <div class="row g-4 mb-5">
      <?php $__currentLoopData = $clubs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-6 col-md-4 col-lg-3 fade-up delay-<?php echo e(($i%4)+1); ?>">
        <div class="client-logo"><div>
          <?php if($client->logo_image): ?><img src="<?php echo e(asset('storage/'.$client->logo_image)); ?>" alt="<?php echo e($client->name); ?>" style="max-height:40px;margin-bottom:8px;filter:brightness(0)invert(1);opacity:0.6">
          <?php else: ?><div style="font-size:2rem;margin-bottom:8px;text-align:center"><?php echo e($client->icon); ?></div><?php endif; ?>
          <span><?php echo e($client->name); ?></span>
        </div></div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

    <?php if($leagues->count()): ?>
    <div class="text-center mb-5"><span class="section-label">Leagues</span><h2 class="section-title">Leagues &amp; Events</h2><div class="divider divider-center"></div></div>
    <div class="row g-4 mb-5">
      <?php $__currentLoopData = $leagues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-6 col-md-4 col-lg-3 fade-up delay-<?php echo e(($i%4)+1); ?>">
        <div class="client-logo"><div>
          <?php if($client->logo_image): ?><img src="<?php echo e(asset('storage/'.$client->logo_image)); ?>" alt="<?php echo e($client->name); ?>" style="max-height:40px;margin-bottom:8px;filter:brightness(0)invert(1);opacity:0.6">
          <?php else: ?><div style="font-size:2rem;margin-bottom:8px;text-align:center"><?php echo e($client->icon); ?></div><?php endif; ?>
          <span><?php echo e($client->name); ?></span>
        </div></div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

    <?php if($venues->count()): ?>
    <div class="text-center mb-5"><span class="section-label">Venues</span><h2 class="section-title">Sports Venues &amp; Arenas</h2><div class="divider divider-center"></div></div>
    <div class="row g-4 mb-5">
      <?php $__currentLoopData = $venues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-6 col-md-4 col-lg-3 fade-up delay-<?php echo e(($i%4)+1); ?>">
        <div class="client-logo"><div>
          <?php if($client->logo_image): ?><img src="<?php echo e(asset('storage/'.$client->logo_image)); ?>" alt="<?php echo e($client->name); ?>" style="max-height:40px;margin-bottom:8px;filter:brightness(0)invert(1);opacity:0.6">
          <?php else: ?><div style="font-size:2rem;margin-bottom:8px;text-align:center"><?php echo e($client->icon); ?></div><?php endif; ?>
          <span><?php echo e($client->name); ?></span>
        </div></div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

    <?php if($international->count()): ?>
    <div class="text-center mb-5"><span class="section-label">International</span><h2 class="section-title">International Partners</h2><div class="divider divider-center"></div></div>
    <div class="row g-4 mb-5">
      <?php $__currentLoopData = $international; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-6 col-md-4 col-lg-3 fade-up delay-<?php echo e(($i%4)+1); ?>">
        <div class="client-logo"><div>
          <?php if($client->logo_image): ?><img src="<?php echo e(asset('storage/'.$client->logo_image)); ?>" alt="<?php echo e($client->name); ?>" style="max-height:40px;margin-bottom:8px">
          <?php else: ?><div style="font-size:2rem;margin-bottom:8px;text-align:center"><?php echo e($client->icon); ?></div><?php endif; ?>
          <span><?php echo e($client->name); ?></span>
        </div></div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php if($testimonials->count()): ?>
<section class="bg-dark">
  <div class="container">
    <div class="text-center mb-5"><span class="section-label">What They Say</span><h2 class="section-title">Client Testimonials</h2><div class="divider divider-center"></div></div>
    <div class="row g-4">
      <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-md-6 fade-up delay-<?php echo e(($i%3)+1); ?>">
        <div class="testimonial-card h-100">
          <p class="testimonial-text"><?php echo e($t->content); ?></p>
          <div class="testimonial-author">— <?php echo e($t->author); ?><?php echo e($t->role ? ', '.$t->role : ''); ?></div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/pages/clients.blade.php ENDPATH**/ ?>