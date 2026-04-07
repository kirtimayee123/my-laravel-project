<?php $__env->startSection('title', 'Contact'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-hero">
  <div class="page-hero-grid"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="breadcrumb"><a href="<?php echo e(route('home')); ?>">Home</a> <i class="fas fa-chevron-right"></i> Contact</div>
    <span class="section-label">Get In Touch</span>
    <h1>Let's Build Something <span style="color:var(--accent)">Together</span></h1>
    <p class="hero-sub" style="max-width:560px;color:#999;margin-top:16px">Tell us about your club, venue, or sports business. We will come back with a clear proposal within 48 hours.</p>
  </div>
</div>

<section>
  <div class="container">
    <?php if(session('success')): ?>
    <div style="background:rgba(0,229,255,0.1);border:1px solid var(--accent);border-radius:var(--radius);padding:16px 20px;margin-bottom:32px;color:var(--accent)">
      <i class="fas fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <div class="row g-5">
      <div class="col-lg-4">
        <div class="fade-up">
          <span class="section-label">Reach Us</span>
          <h2 class="section-title" style="font-size:clamp(1.5rem,3vw,2.5rem)">Contact Details</h2>
          <div class="divider"></div>
        </div>
        <div class="fade-up delay-1">
          <div style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:var(--radius);padding:24px;margin-bottom:16px">
            <div style="display:flex;align-items:center;gap:14px">
              <div style="width:44px;height:44px;min-width:44px;background:rgba(37,211,102,0.1);border:1px solid rgba(37,211,102,0.2);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;color:#25D366;font-size:1.2rem"><i class="fab fa-whatsapp"></i></div>
              <div>
                <div style="font-family:var(--font-cond);font-size:0.75rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:3px">WhatsApp</div>
                <a href="https://wa.me/<?php echo e($settings['whatsapp_number'] ?? '919999999999'); ?>" target="_blank" style="font-weight:600;color:var(--white);font-size:0.95rem">+91 <?php echo e(substr($settings['whatsapp_number'] ?? '919999999999', 2)); ?></a>
              </div>
            </div>
          </div>
          <div style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:var(--radius);padding:24px;margin-bottom:16px">
            <div style="display:flex;align-items:center;gap:14px">
              <div style="width:44px;height:44px;min-width:44px;background:rgba(0,229,255,0.1);border:1px solid rgba(0,229,255,0.2);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;color:var(--accent);font-size:1.2rem"><i class="fas fa-envelope"></i></div>
              <div>
                <div style="font-family:var(--font-cond);font-size:0.75rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:3px">Email</div>
                <a href="mailto:<?php echo e($settings['email'] ?? 'hello@slidetackle.com'); ?>" style="font-weight:600;color:var(--white);font-size:0.95rem"><?php echo e($settings['email'] ?? 'hello@slidetackle.com'); ?></a>
              </div>
            </div>
          </div>
          <div style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:var(--radius);padding:24px;margin-bottom:32px">
            <div style="display:flex;align-items:center;gap:14px">
              <div style="width:44px;height:44px;min-width:44px;background:rgba(255,61,0,0.1);border:1px solid rgba(255,61,0,0.2);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;color:var(--accent2);font-size:1.2rem"><i class="fas fa-map-marker-alt"></i></div>
              <div>
                <div style="font-family:var(--font-cond);font-size:0.75rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:3px">Location</div>
                <span style="font-weight:600;color:var(--white);font-size:0.95rem"><?php echo e($settings['location'] ?? 'Bangalore, India'); ?></span>
              </div>
            </div>
          </div>
          <a href="https://wa.me/<?php echo e($settings['whatsapp_number'] ?? '919999999999'); ?>" target="_blank" class="btn btn-whatsapp w-100 btn-lg mb-3"><i class="fab fa-whatsapp"></i> Chat on WhatsApp</a>
          <p style="font-size:0.8rem;color:var(--muted);text-align:center">Typically replies within 1 hour</p>
        </div>
      </div>

      <div class="col-lg-8 fade-up delay-2">
        <div style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:var(--radius);padding:40px;position:relative;overflow:hidden">
          <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--accent),var(--accent2))"></div>
          <h3 style="margin-bottom:8px">Send Us a Message</h3>
          <p style="color:var(--muted);font-size:0.9rem;margin-bottom:32px">Fill in your details and we will get back to you within 48 hours with a custom plan.</p>

          <form action="<?php echo e(route('contact.submit')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Full Name *</label>
                  <input type="text" name="name" class="form-control" placeholder="Your name" value="<?php echo e(old('name')); ?>" required>
                  <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:var(--accent2);font-size:0.8rem;margin-top:4px"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Phone Number</label>
                  <input type="tel" name="phone" class="form-control" placeholder="+91 XXXXX XXXXX" value="<?php echo e(old('phone')); ?>">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Email Address *</label>
                  <input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?php echo e(old('email')); ?>" required>
                  <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:var(--accent2);font-size:0.8rem;margin-top:4px"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Service Required</label>
                  <select name="service" class="form-control">
                    <option value="">Select a service</option>
                    <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s->title); ?>" <?php echo e(old('service') == $s->title ? 'selected' : ''); ?>><?php echo e($s->title); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <option value="Other">Other / Not Sure</option>
                  </select>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <label class="form-label">Tell Us About Your Project</label>
                  <textarea name="message" class="form-control" placeholder="Tell us about your club, venue, or what you're looking to achieve..."><?php echo e(old('message')); ?></textarea>
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg w-100"><i class="fas fa-paper-plane me-2"></i> Send Message</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/pages/contact.blade.php ENDPATH**/ ?>