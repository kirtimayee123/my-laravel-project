<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $__env->yieldContent('title', 'Slide Tackle'); ?> — Sports Marketing & Management</title>
  <meta name="description" content="<?php echo $__env->yieldContent('meta_desc', $settings['meta_description'] ?? 'Slide Tackle - Sports Marketing & Management'); ?>" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="/slide-tackle-laravel/public/css/style.css" />
<link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">

  <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

  <!-- NAVBAR -->
  <!-- NAVBAR -->
  <nav id="navbar">
    <a href="<?php echo e(route('home')); ?>" class="nav-logo">SLIDE<span>TACKLE</span></a>

    <div class="nav-links">
      <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a>
      <a href="<?php echo e(route('about')); ?>" class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">About</a>
      <a href="<?php echo e(route('services')); ?>" class="<?php echo e(request()->routeIs('services') ? 'active' : ''); ?>">Services</a>
      <a href="<?php echo e(route('work')); ?>" class="<?php echo e(request()->routeIs('work') ? 'active' : ''); ?>">Work</a>
      <a href="<?php echo e(route('clients')); ?>" class="<?php echo e(request()->routeIs('clients') ? 'active' : ''); ?>">Clients</a>
      <a href="<?php echo e(route('insights')); ?>" class="<?php echo e(request()->routeIs('insights*') ? 'active' : ''); ?>">Insights</a>
      <a href="<?php echo e(route('contact')); ?>" class="<?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>">Contact</a>
    </div>

    <div class="nav-actions">
      <a href="https://wa.me/<?php echo e($settings['whatsapp_number'] ?? '919999999999'); ?>" target="_blank" class="btn btn-whatsapp btn-sm nav-cta">
        <i class="fab fa-whatsapp"></i> WhatsApp Us
      </a>
      <a href="<?php echo e(route('admin.login')); ?>" class="btn btn-outline-primary btn-sm nav-cta ms-2">
        <i class="fas fa-user"></i> Login
      </a>

      <button id="theme-toggle" class="theme-switch ms-2" aria-label="Toggle theme" title="Toggle theme">
  <span class="theme-switch__track">
    <span class="theme-switch__thumb"></span>
  </span>
</button>
    </div>

    <button class="hamburger" aria-label="Toggle menu"><span></span><span></span><span></span></button>
  </nav>


  <div class="mobile-menu">
    <a href="<?php echo e(route('home')); ?>">Home</a>
    <a href="<?php echo e(route('about')); ?>">About</a>
    <a href="<?php echo e(route('services')); ?>">Services</a>
    <a href="<?php echo e(route('work')); ?>">Work</a>
    <a href="<?php echo e(route('clients')); ?>">Clients</a>
    <a href="<?php echo e(route('insights')); ?>">Insights</a>
    <a href="<?php echo e(route('contact')); ?>">Contact</a>
  </div>

  <?php echo $__env->yieldContent('content'); ?>

  <!-- Sticky WhatsApp -->
  <a id="sticky-wa" href="https://wa.me/<?php echo e($settings['whatsapp_number'] ?? '919999999999'); ?>" target="_blank" title="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-4">
          <div class="footer-logo">SLIDE<span>TACKLE</span></div>
          <p class="footer-tagline"><?php echo e($settings['footer_tagline'] ?? 'Helping sports clubs, academies, venues, and businesses grow.'); ?></p>
          <div class="social-icons mt-4">
            <a href="<?php echo e($settings['instagram_url'] ?? '#'); ?>" class="social-icon" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="<?php echo e($settings['facebook_url'] ?? '#'); ?>" class="social-icon" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="<?php echo e($settings['linkedin_url'] ?? '#'); ?>" class="social-icon" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            <a href="<?php echo e($settings['youtube_url'] ?? '#'); ?>" class="social-icon" target="_blank"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <div class="footer-heading">Company</div>
          <div class="footer-links">
            <a href="<?php echo e(route('home')); ?>">Home</a>
            <a href="<?php echo e(route('about')); ?>">About</a>
            <a href="<?php echo e(route('services')); ?>">Services</a>
            <a href="<?php echo e(route('work')); ?>">Work</a>
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <div class="footer-heading">More</div>
          <div class="footer-links">
            <a href="<?php echo e(route('clients')); ?>">Clients</a>
            <a href="<?php echo e(route('insights')); ?>">Insights</a>
            <a href="<?php echo e(route('contact')); ?>">Contact</a>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="footer-heading">Contact</div>
          <div class="footer-contact-item"><i class="fas fa-map-marker-alt"></i><span><?php echo e($settings['location'] ?? 'Bangalore, India'); ?></span></div>
          <div class="footer-contact-item"><i class="fab fa-whatsapp"></i><a href="https://wa.me/<?php echo e($settings['whatsapp_number'] ?? '919999999999'); ?>" target="_blank" style="color:var(--muted)">+91 <?php echo e(substr($settings['whatsapp_number'] ?? '919999999999', 2)); ?></a></div>
          <div class="footer-contact-item"><i class="fas fa-envelope"></i><a href="mailto:<?php echo e($settings['email'] ?? 'hello@slidetackle.com'); ?>" style="color:var(--muted)"><?php echo e($settings['email'] ?? 'hello@slidetackle.com'); ?></a></div>
          <a href="<?php echo e(route('contact')); ?>" class="btn btn-primary btn-sm mt-3">Get a Proposal</a>
        </div>
      </div>
      <div class="footer-bottom">
        <p>© <?php echo e(date('Y')); ?> Slide Tackle. All rights reserved.</p>
        <div class="social-icons">
          <a href="<?php echo e($settings['instagram_url'] ?? '#'); ?>" class="social-icon" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="<?php echo e($settings['linkedin_url'] ?? '#'); ?>" class="social-icon" target="_blank"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo e(asset('js/main.js')); ?>"></script>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>