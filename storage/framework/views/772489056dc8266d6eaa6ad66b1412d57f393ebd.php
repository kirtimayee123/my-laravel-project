<?php $__env->startSection('title', 'Insights'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="breadcrumb"><a href="<?php echo e(route('home')); ?>">Home</a> <i class="fas fa-chevron-right"></i> Insights</div>
    <span class="section-label">Blog &amp; Resources</span>
    <h1>Sports Business <span style="color:var(--accent)">Insights</span></h1>
    <p class="hero-sub" style="max-width:560px;color:#999;margin-top:16px">Practical perspectives on sports marketing, club management, and building sustainable sports businesses in India.</p>
  </div>
</div>

<section>
  <div class="container">
    <?php if($featured): ?>
    <div class="row g-5 mb-5 pb-5" style="border-bottom:1px solid var(--dark-border)">
      <div class="col-lg-6 fade-up">
        <div class="blog-thumb" style="height:300px;border-radius:var(--radius);border:1px solid var(--dark-border);font-size:4rem">
          <?php if($featured->featured_image): ?>
            <img src="<?php echo e(asset('storage/'.$featured->featured_image)); ?>" alt="<?php echo e($featured->title); ?>" style="width:100%;height:100%;object-fit:cover;border-radius:var(--radius)">
          <?php else: ?>
            <?php echo e($featured->icon); ?>

          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-6 fade-up delay-2" style="display:flex;flex-direction:column;justify-content:center">
        <span class="badge badge-red mb-3">Featured</span>
        <div class="muted-text mb-2"><?php echo e($featured->category); ?> · <?php echo e($featured->read_time); ?></div>
        <h2 class="section-title" style="font-size:clamp(1.5rem,3vw,2.5rem)"><?php echo e($featured->title); ?></h2>
        <div class="divider"></div>
        <p style="color:var(--muted)"><?php echo e($featured->excerpt); ?></p>
        <a href="<?php echo e(route('post', $featured->slug)); ?>" class="btn btn-primary mt-4">Read Article <i class="fas fa-arrow-right"></i></a>
      </div>
    </div>
    <?php endif; ?>

    <div class="row g-4">
      <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-md-6 col-lg-4 fade-up delay-<?php echo e(($i%3)+1); ?>">
        <div class="blog-card h-100">
          <div class="blog-thumb" style="font-size:3rem">
            <?php if($post->featured_image): ?>
              <img src="<?php echo e(asset('storage/'.$post->featured_image)); ?>" alt="<?php echo e($post->title); ?>" style="width:100%;height:180px;object-fit:cover">
            <?php else: ?>
              <?php echo e($post->icon); ?>

            <?php endif; ?>
          </div>
          <div class="blog-info">
            <div class="muted-text"><?php echo e($post->category); ?> · <?php echo e($post->read_time); ?></div>
            <h4><?php echo e($post->title); ?></h4>
            <p><?php echo e(Str::limit($post->excerpt, 120)); ?></p>
            <a href="<?php echo e(route('post', $post->slug)); ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/pages/insights.blade.php ENDPATH**/ ?>