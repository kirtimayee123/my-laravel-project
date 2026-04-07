<?php $__env->startSection('title', $settings['site_name'] ?? 'Slide Tackle'); ?>

<?php $__env->startSection('content'); ?>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="container">
    <div class="row">
      <div class="col-lg-8">
        <div class="hero-content">
          <div class="hero-eyebrow">Sports Marketing & Management</div>
          <h1><?php echo e($settings['hero_headline'] ?? 'Sports Marketing & Management Built for Sports Brands'); ?></h1>
          <p class="hero-sub"><?php echo e($settings['hero_subtext'] ?? 'We help clubs, academies, leagues, and sports venues grow through content, strategy, partnerships, and execution.'); ?></p>
          <div class="hero-btns">
            <a href="<?php echo e(route('contact')); ?>" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> Get a Proposal</a>
            <a href="https://wa.me/<?php echo e($settings['whatsapp_number'] ?? '919999999999'); ?>" target="_blank" class="btn btn-whatsapp btn-lg"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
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
    <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="ticker-item"><?php echo e($s->title); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="ticker-item"><?php echo e($s->title); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
        <a href="<?php echo e(route('services')); ?>" class="btn btn-outline">Explore Services <i class="fas fa-arrow-right"></i></a>
      </div>
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-6 fade-up delay-1">
            <div class="stat-box"><div class="stat-number"><?php echo e($settings['stat_projects'] ?? '50+'); ?></div><div class="stat-label">Projects Executed</div></div>
          </div>
          <div class="col-6 fade-up delay-2">
            <div class="stat-box"><div class="stat-number"><?php echo e($settings['stat_brands'] ?? '15+'); ?></div><div class="stat-label">Sports Brands</div></div>
          </div>
          <div class="col-6 fade-up delay-3">
            <div class="stat-box"><div class="stat-number"><?php echo e($settings['stat_verticals'] ?? '7'); ?></div><div class="stat-label">Service Verticals</div></div>
          </div>
          <div class="col-6 fade-up delay-4">
            <div class="stat-box"><div class="stat-number"><?php echo e($settings['stat_countries'] ?? '3+'); ?></div><div class="stat-label">Countries Reached</div></div>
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
      <?php $__currentLoopData = $services->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-md-6 col-lg-4 fade-up delay-<?php echo e(($i % 3) + 1); ?>">
        <a href="<?php echo e(route('services')); ?>#<?php echo e($service->slug); ?>" class="card p-4 d-block h-100">
          <div class="service-icon"><?php echo e($service->icon); ?></div>
          <h4><?php echo e($service->title); ?></h4>
          <p class="mt-2" style="font-size:0.9rem;color:var(--muted)"><?php echo e($service->short_desc); ?></p>
        </a>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="text-center mt-5">
      <a href="<?php echo e(route('services')); ?>" class="btn btn-outline">View All Services <i class="fas fa-arrow-right"></i></a>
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
      <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-md-6 col-lg-4 fade-up delay-<?php echo e($i + 1); ?>">
        <div class="portfolio-card">
          <?php if($project->thumb_image): ?>
            <img src="<?php echo e(asset('storage/'.$project->thumb_image)); ?>" alt="<?php echo e($project->title); ?>" style="width:100%;height:200px;object-fit:cover">
          <?php else: ?>
            <div class="portfolio-thumb"><?php echo e($project->thumb_text); ?></div>
          <?php endif; ?>
          <div class="portfolio-info">
            <span class="badge<?php echo e($project->badge_type === 'red' ? ' badge-red' : ''); ?> mb-2"><?php echo e($project->badge); ?></span>
            <h4><?php echo e($project->title); ?></h4>
            <p><?php echo e($project->short_desc); ?></p>
            <a href="<?php echo e(route('work')); ?>" class="btn btn-sm btn-outline">View Project</a>
          </div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="text-center mt-5">
      <a href="<?php echo e(route('work')); ?>" class="btn btn-primary">See All Projects <i class="fas fa-arrow-right"></i></a>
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
        <?php $__currentLoopData = $whyUs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="check-item fade-up delay-<?php echo e($i + 1); ?>">
          <div class="check-icon"><i class="fas fa-check"></i></div>
          <p><strong><?php echo e($item->title); ?></strong><?php echo e($item->description ? ' — '.$item->description : ''); ?></p>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
      <?php $__currentLoopData = $process; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-md-6 col-lg-3 fade-up delay-<?php echo e($i + 1); ?>">
        <div class="process-step flex-column">
          <div class="step-number"><?php echo e($step->step_number); ?></div>
          <div class="step-content">
            <h4><?php echo e($step->title); ?></h4>
            <p><?php echo e($step->description); ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
      <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-6 col-md-4 col-lg-2 fade-up delay-<?php echo e(($i % 5) + 1); ?>">
        <div class="client-logo">
          <?php if($client->logo_image): ?>
            <img src="<?php echo e(asset('storage/'.$client->logo_image)); ?>" alt="<?php echo e($client->name); ?>" style="max-height:40px;filter:brightness(0) invert(1);opacity:0.6">
          <?php else: ?>
            <span><?php echo e($client->name); ?></span>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="row g-4">
      <?php $__currentLoopData = $testimonials->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-md-6 fade-up delay-<?php echo e($i + 2); ?>">
        <div class="testimonial-card">
          <p class="testimonial-text"><?php echo e($t->content); ?></p>
          <div class="testimonial-author">— <?php echo e($t->author); ?><?php echo e($t->role ? ', '.$t->role : ''); ?></div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
          <a href="<?php echo e(route('contact')); ?>" class="btn btn-primary btn-lg">Get a Proposal</a>
          <a href="https://wa.me/<?php echo e($settings['whatsapp_number'] ?? '919999999999'); ?>" target="_blank" class="btn btn-whatsapp btn-lg"><i class="fab fa-whatsapp"></i> Chat Now</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/pages/home.blade.php ENDPATH**/ ?>