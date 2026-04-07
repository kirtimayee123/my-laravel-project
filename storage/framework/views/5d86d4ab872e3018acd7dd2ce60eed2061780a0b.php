<?php $__env->startSection('title', 'Process Steps'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>Process Steps</h2><a href="<?php echo e(route('admin.process.create')); ?>" class="btn-st primary"><i class="fas fa-plus"></i> Add Step</a></div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Step #</th><th>Title</th><th>Description</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><span style="font-family:'Bebas Neue',sans-serif;font-size:1.4rem;color:var(--accent)"><?php echo e($step->step_number); ?></span></td>
        <td style="font-weight:600"><?php echo e($step->title); ?></td>
        <td class="text-muted-st"><?php echo e(Str::limit($step->description, 60)); ?></td>
        <td><span class="badge-st <?php echo e($step->is_active ? "active" : "inactive"); ?>"><?php echo e($step->is_active ? "Active" : "Hidden"); ?></span></td>
        <td><div style="display:flex;gap:6px">
          <a href="<?php echo e(route("admin.process.edit", $step)); ?>" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="<?php echo e(route("admin.process.toggle", $step)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?><button class="btn-st warning sm"><i class="fas fa-eye"></i></button></form>
          <form id="dpr<?php echo e($step->id); ?>" action="<?php echo e(route("admin.process.destroy", $step)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?> <?php echo method_field("DELETE"); ?><button type="button" onclick="confirmDelete('dpr<?php echo e($step->id); ?>')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/process/index.blade.php ENDPATH**/ ?>