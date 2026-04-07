<?php $__env->startSection('title', 'Projects'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header">
  <h2>Projects / Work</h2>
  <a href="<?php echo e(route('admin.projects.create')); ?>" class="btn-st primary"><i class="fas fa-plus"></i> Add Project</a>
</div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Order</th><th>Project</th><th>Badge</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td class="text-muted-st"><?php echo e($p->order); ?></td>
        <td><div style="font-weight:600"><?php echo e($p->title); ?></div><div class="text-muted-st"><?php echo e(Str::limit($p->short_desc, 50)); ?></div></td>
        <td><span class="badge-st <?php echo e($p->badge_type==="red" ? "featured" : "new"); ?>"><?php echo e($p->badge); ?></span></td>
        <td><?php if($p->is_featured): ?><span class="badge-st featured">Featured</span><?php else: ?><span class="text-muted-st">—</span><?php endif; ?></td>
        <td><span class="badge-st <?php echo e($p->is_active ? "active" : "inactive"); ?>"><?php echo e($p->is_active ? "Active" : "Hidden"); ?></span></td>
        <td><div style="display:flex;gap:6px">
          <a href="<?php echo e(route("admin.projects.edit", $p)); ?>" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="<?php echo e(route("admin.projects.feature", $p)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?><button type="submit" class="btn-st warning sm" title="Toggle featured"><i class="fas fa-star"></i></button></form>
          <form action="<?php echo e(route("admin.projects.toggle", $p)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?><button type="submit" class="btn-st secondary sm"><i class="fas fa-<?php echo e($p->is_active ? "eye-slash" : "eye"); ?>"></i></button></form>
          <form id="dp<?php echo e($p->id); ?>" action="<?php echo e(route("admin.projects.destroy", $p)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?> <?php echo method_field("DELETE"); ?><button type="button" onclick="confirmDelete('dp<?php echo e($p->id); ?>')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/projects/index.blade.php ENDPATH**/ ?>