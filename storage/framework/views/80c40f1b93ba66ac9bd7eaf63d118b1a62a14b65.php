<?php $__env->startSection('title', 'Services'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header">
  <h2>Services</h2>
  <a href="<?php echo e(route('admin.services.create')); ?>" class="btn-st primary"><i class="fas fa-plus"></i> Add Service</a>
</div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Order</th><th>Icon</th><th>Title</th><th>Deliverables</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td class="text-muted-st"><?php echo e($s->order); ?></td>
        <td style="font-size:1.4rem"><?php echo e($s->icon); ?></td>
        <td><div style="font-weight:600"><?php echo e($s->title); ?></div><div class="text-muted-st"><?php echo e(Str::limit($s->short_desc, 60)); ?></div></td>
        <td><span class="badge-st new"><?php echo e($s->deliverables_count); ?></span></td>
        <td><span class="badge-st <?php echo e($s->is_active ? "active" : "inactive"); ?>"><?php echo e($s->is_active ? "Active" : "Hidden"); ?></span></td>
        <td><div style="display:flex;gap:6px">
          <a href="<?php echo e(route("admin.services.edit", $s)); ?>" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="<?php echo e(route("admin.services.toggle", $s)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?><button type="submit" class="btn-st warning sm"><i class="fas fa-<?php echo e($s->is_active ? "eye-slash" : "eye"); ?>"></i></button></form>
          <form id="ds<?php echo e($s->id); ?>" action="<?php echo e(route("admin.services.destroy", $s)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?> <?php echo method_field("DELETE"); ?><button type="button" onclick="confirmDelete('ds<?php echo e($s->id); ?>')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/services/index.blade.php ENDPATH**/ ?>