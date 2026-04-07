<?php $__env->startSection('title', 'Clients'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>Clients</h2><a href="<?php echo e(route('admin.clients.create')); ?>" class="btn-st primary"><i class="fas fa-plus"></i> Add Client</a></div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Icon</th><th>Name</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td style="font-size:1.4rem"><?php echo e($c->icon); ?></td>
        <td><div style="font-weight:600"><?php echo e($c->name); ?></div></td>
        <td><span class="badge-st new"><?php echo e(ucfirst($c->category)); ?></span></td>
        <td><span class="badge-st <?php echo e($c->is_active ? "active" : "inactive"); ?>"><?php echo e($c->is_active ? "Active" : "Hidden"); ?></span></td>
        <td><div style="display:flex;gap:6px">
          <a href="<?php echo e(route("admin.clients.edit", $c)); ?>" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="<?php echo e(route("admin.clients.toggle", $c)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?><button class="btn-st warning sm"><i class="fas fa-eye"></i></button></form>
          <form id="dc<?php echo e($c->id); ?>" action="<?php echo e(route("admin.clients.destroy", $c)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?> <?php echo method_field("DELETE"); ?><button type="button" onclick="confirmDelete('dc<?php echo e($c->id); ?>')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/clients/index.blade.php ENDPATH**/ ?>