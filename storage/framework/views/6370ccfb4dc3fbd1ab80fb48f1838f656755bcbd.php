<?php $__env->startSection('title', 'Blog / Insights'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>Blog / Insights</h2><a href="<?php echo e(route('admin.posts.create')); ?>" class="btn-st primary"><i class="fas fa-plus"></i> New Post</a></div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Icon</th><th>Title</th><th>Category</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td style="font-size:1.4rem"><?php echo e($p->icon); ?></td>
        <td><div style="font-weight:600"><?php echo e(Str::limit($p->title,60)); ?></div><div class="text-muted-st"><?php echo e($p->read_time); ?></div></td>
        <td><span class="badge-st new"><?php echo e($p->category); ?></span></td>
        <td><?php if($p->is_featured): ?><span class="badge-st featured">Featured</span><?php else: ?><span class="text-muted-st">—</span><?php endif; ?></td>
        <td><span class="badge-st <?php echo e($p->is_active ? "active" : "inactive"); ?>"><?php echo e($p->is_active ? "Active" : "Hidden"); ?></span></td>
        <td><div style="display:flex;gap:6px">
          <a href="<?php echo e(route("admin.posts.edit", $p)); ?>" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="<?php echo e(route("admin.posts.feature", $p)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?><button class="btn-st warning sm" title="Set as featured"><i class="fas fa-star"></i></button></form>
          <form action="<?php echo e(route("admin.posts.toggle", $p)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?><button class="btn-st secondary sm"><i class="fas fa-eye"></i></button></form>
          <form id="dp<?php echo e($p->id); ?>" action="<?php echo e(route("admin.posts.destroy", $p)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?> <?php echo method_field("DELETE"); ?><button type="button" onclick="confirmDelete('dp<?php echo e($p->id); ?>')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/posts/index.blade.php ENDPATH**/ ?>