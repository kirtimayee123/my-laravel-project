<?php $__env->startSection('title', 'Work'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="breadcrumb"><a href="<?php echo e(route('home')); ?>">Home</a> <i class="fas fa-chevron-right"></i> Work</div>
    <span class="section-label">Portfolio</span>
    <h1>Execution That <span style="color:var(--accent)">Speaks</span></h1>
    <p class="hero-sub" style="max-width:560px;color:#999;margin-top:16px">A selection of projects where we built brands, ran operations, and delivered results for clubs, venues, and sports businesses.</p>
  </div>
</div>

<section>
  <div class="container">
    <?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="row align-items-center g-5 mb-5 pb-5 <?php echo e($i % 2 === 1 ? 'flex-lg-row-reverse' : ''); ?>" style="border-bottom:1px solid var(--dark-border)">
      <div class="col-lg-5 fade-up">
        <?php if($project->thumb_image): ?>
          <img src="<?php echo e(asset('storage/'.$project->thumb_image)); ?>" alt="<?php echo e($project->title); ?>" style="width:100%;height:280px;object-fit:cover;border-radius:var(--radius);border:1px solid var(--dark-border)">
        <?php else: ?>
          <div class="portfolio-thumb" style="height:280px;border-radius:var(--radius);border:1px solid var(--dark-border);font-size:4rem"><?php echo e($project->thumb_text); ?></div>
        <?php endif; ?>
      </div>
      <div class="col-lg-7 fade-up delay-2">
        <span class="badge<?php echo e($project->badge_type === 'red' ? ' badge-red' : ''); ?> mb-3"><?php echo e($project->badge); ?></span>
        <h2 class="section-title"><?php echo e($project->title); ?></h2>
        <div class="divider"></div>
        <?php if($project->challenge): ?>
        <p style="color:var(--muted);margin-bottom:16px"><strong style="color:var(--accent)">Challenge:</strong> <?php echo e($project->challenge); ?></p>
        <?php endif; ?>
        <?php if($project->tags->count()): ?>
        <div class="mb-4">
          <div style="font-family:var(--font-cond);font-size:0.78rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:12px">What We Did</div>
          <div class="d-flex flex-wrap gap-2">
            <?php $__currentLoopData = $project->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="badge"><?php echo e($tag->tag); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </div>
        <?php endif; ?>
        <?php if($project->outcome): ?>
        <div style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:var(--radius);padding:16px;border-left:3px solid var(--accent)">
          <div style="font-family:var(--font-cond);font-size:0.78rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--accent);margin-bottom:4px">Outcome</div>
          <p style="margin:0;font-size:0.9rem"><?php echo e($project->outcome); ?></p>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php if($more->count()): ?>
    <h3 class="mb-4 fade-up">More Projects</h3>
    <div class="row g-4">
      <?php $__currentLoopData = $more; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-md-6 col-lg-4 fade-up delay-<?php echo e(($i % 3) + 1); ?>">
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
            <?php if($project->tags->count()): ?>
            <div class="d-flex flex-wrap gap-1">
              <?php $__currentLoopData = $project->tags->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="badge" style="font-size:0.7rem"><?php echo e($tag->tag); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<section style="background:linear-gradient(135deg,rgba(0,229,255,0.06),rgba(255,61,0,0.04));border-top:1px solid var(--dark-border)">
  <div class="container text-center">
    <h2 class="mb-3">Want Results Like These?</h2>
    <p style="color:var(--muted);margin-bottom:32px">Let's talk about what we can build for your sports brand.</p>
    <a href="<?php echo e(route('contact')); ?>" class="btn btn-primary btn-lg me-3">Get a Proposal</a>
    <a href="<?php echo e(route('services')); ?>" class="btn btn-outline btn-lg">Our Services</a>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/pages/work.blade.php ENDPATH**/ ?>