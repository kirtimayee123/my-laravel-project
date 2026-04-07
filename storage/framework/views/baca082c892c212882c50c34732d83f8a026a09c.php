<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card cyan">
      <div class="stat-number" style="color:var(--accent)"><?php echo e($stats['services']); ?></div>
      <div class="stat-label">Services</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card red">
      <div class="stat-number" style="color:var(--accent2)"><?php echo e($stats['projects']); ?></div>
      <div class="stat-label">Projects</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card green">
      <div class="stat-number" style="color:var(--success)"><?php echo e($stats['clients']); ?></div>
      <div class="stat-label">Clients</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card yellow">
      <div class="stat-number" style="color:var(--warning)"><?php echo e($stats['new_enquiries']); ?></div>
      <div class="stat-label">New Enquiries</div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="stat-card cyan"><div class="stat-number" style="color:var(--accent)"><?php echo e($stats['posts']); ?></div><div class="stat-label">Blog Posts</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat-card red"><div class="stat-number" style="color:var(--accent2)"><?php echo e($stats['testimonials']); ?></div><div class="stat-label">Testimonials</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat-card green"><div class="stat-number" style="color:var(--success)"><?php echo e($stats['enquiries']); ?></div><div class="stat-label">Total Enquiries</div></div></div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card">
      <div class="st-card-header">
        <h3>Recent Enquiries</h3>
        <a href="<?php echo e(route('admin.enquiries.index')); ?>" class="btn-st secondary sm">View All</a>
      </div>
      <table class="st-table">
        <thead><tr><th>Name</th><th>Service</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
          <?php $__currentLoopData = $recent_enquiries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr>
            <td>
              <div style="font-weight:600"><?php echo e($e->name); ?></div>
              <div class="text-muted-st"><?php echo e($e->email); ?></div>
            </td>
            <td><span class="text-muted-st"><?php echo e($e->service ?? '—'); ?></span></td>
            <td>
              <span class="badge-st <?php echo e($e->status === 'new' ? 'new' : ($e->status === 'in_progress' ? 'progress' : ($e->status === 'resolved' ? 'resolved' : 'spam'))); ?>"><?php echo e(ucfirst(str_replace('_',' ',$e->status))); ?></span>
            </td>
            <td class="text-muted-st"><?php echo e($e->created_at->format('d M Y')); ?></td>
            <td><a href="<?php echo e(route('admin.enquiries.show', $e)); ?>" class="btn-st secondary sm">View</a></td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php if($recent_enquiries->isEmpty()): ?>
          <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:32px">No enquiries yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card h-100">
      <div class="st-card-header"><h3>Quick Actions</h3></div>
      <div class="st-card-body" style="display:flex;flex-direction:column;gap:12px">
        <a href="<?php echo e(route('admin.services.create')); ?>" class="btn-st primary" style="justify-content:center"><i class="fas fa-plus"></i> Add Service</a>
        <a href="<?php echo e(route('admin.projects.create')); ?>" class="btn-st primary" style="justify-content:center"><i class="fas fa-plus"></i> Add Project</a>
        <a href="<?php echo e(route('admin.posts.create')); ?>" class="btn-st primary" style="justify-content:center"><i class="fas fa-plus"></i> New Blog Post</a>
        <a href="<?php echo e(route('admin.clients.create')); ?>" class="btn-st secondary" style="justify-content:center"><i class="fas fa-plus"></i> Add Client</a>
        <a href="<?php echo e(route('admin.testimonials.create')); ?>" class="btn-st secondary" style="justify-content:center"><i class="fas fa-plus"></i> Add Testimonial</a>
        <hr class="divider-h">
        <a href="<?php echo e(route('admin.settings')); ?>" class="btn-st secondary" style="justify-content:center"><i class="fas fa-cog"></i> Site Settings</a>
        <a href="<?php echo e(route('home')); ?>" target="_blank" class="btn-st secondary" style="justify-content:center"><i class="fas fa-external-link-alt"></i> View Website</a>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>