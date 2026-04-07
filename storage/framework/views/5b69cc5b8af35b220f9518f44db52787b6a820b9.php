<?php $__env->startSection('title', 'Testimonials'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>Testimonials</h2><a href="<?php echo e(route('admin.testimonials.create')); ?>" class="btn-st primary"><i class="fas fa-plus"></i> Add</a></div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Author</th><th>Content</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><div style="font-weight:600"><?php echo e($t->author); ?></div><div class="text-muted-st"><?php echo e($t->role); ?></div></td>
        <td class="text-muted-st"><?php echo e(Str::limit($t->content, 80)); ?></td>
        <td><?php if($t->is_featured): ?><span class="badge-st featured">Featured</span><?php else: ?><span class="text-muted-st">—</span><?php endif; ?></td>
        <td><span class="badge-st <?php echo e($t->is_active ? "active" : "inactive"); ?>"><?php echo e($t->is_active ? "Active" : "Hidden"); ?></span></td>
        <td><div style="display:flex;gap:6px">
          <a href="<?php echo e(route("admin.testimonials.edit", $t)); ?>" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="<?php echo e(route("admin.testimonials.toggle", $t)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?><button class="btn-st warning sm"><i class="fas fa-eye"></i></button></form>
          <form id="dt<?php echo e($t->id); ?>" action="<?php echo e(route("admin.testimonials.destroy", $t)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?> <?php echo method_field("DELETE"); ?><button type="button" onclick="confirmDelete('dt<?php echo e($t->id); ?>')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/testimonials/index.blade.php ENDPATH**/ ?>