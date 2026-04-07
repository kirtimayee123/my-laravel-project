<?php $__env->startSection('title', 'Add Process Step'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>Add Process Step</h2><a href="<?php echo e(route('admin.process.index')); ?>" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
<form action="<?php echo e(route('admin.process.store')); ?>" method="POST">
<?php echo csrf_field(); ?>
<div class="st-card">
  <div class="st-card-header"><h3>Step Details</h3></div>
  <div class="st-card-body">
    <div class="row g-3">
      <div class="col-md-3"><div class="form-group"><label class="form-label-st">Step Number *</label><input type="text" name="step_number" class="form-control-st" required placeholder="01"></div></div>
      <div class="col-md-9"><div class="form-group"><label class="form-label-st">Title *</label><input type="text" name="title" class="form-control-st" required placeholder="Understand Your Objective"></div></div>
    </div>
    <div class="form-group"><label class="form-label-st">Description</label><textarea name="description" class="form-control-st" rows="3"></textarea></div>
    <div class="row g-3 align-items-end">
      <div class="col-md-4"><div class="form-group mb-0"><label class="form-label-st">Order</label><input type="number" name="order" class="form-control-st" value="1"></div></div>
      <div class="col-md-4"><label class="form-check-st"><input type="checkbox" name="is_active" checked><span>Active</span></label></div>
      <div class="col-md-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Save Step</button></div>
    </div>
  </div>
</div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/process/create.blade.php ENDPATH**/ ?>