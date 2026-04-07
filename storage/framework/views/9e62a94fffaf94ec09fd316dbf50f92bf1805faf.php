<?php $__env->startSection('title', 'Why Us Points'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>Why Us Points</h2><a href="<?php echo e(route('admin.why-us.create')); ?>" class="btn-st primary"><i class="fas fa-plus"></i> Add Point</a></div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Order</th><th>Title</th><th>Description</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td class="text-muted-st"><?php echo e($item->order); ?></td>
        <td style="font-weight:600"><?php echo e($item->title); ?></td>
        <td class="text-muted-st"><?php echo e(Str::limit($item->description, 60)); ?></td>
        <td><span class="badge-st <?php echo e($item->is_active ? "active" : "inactive"); ?>"><?php echo e($item->is_active ? "Active" : "Hidden"); ?></span></td>
        <td><div style="display:flex;gap:6px">
          <a href="<?php echo e(route("admin.why-us.edit", $item)); ?>" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="<?php echo e(route("admin.why-us.toggle", $item)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?><button class="btn-st warning sm"><i class="fas fa-eye"></i></button></form>
          <form id="dw<?php echo e($item->id); ?>" action="<?php echo e(route("admin.why-us.destroy", $item)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?> <?php echo method_field("DELETE"); ?><button type="button" onclick="confirmDelete('dw<?php echo e($item->id); ?>')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/why-us/index.blade.php ENDPATH**/ ?>