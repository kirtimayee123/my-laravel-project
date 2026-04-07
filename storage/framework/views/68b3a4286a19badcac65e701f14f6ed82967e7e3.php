<?php $__env->startSection('title', 'Add Why Us Point'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>Add Why Us Point</h2><a href="<?php echo e(route('admin.why-us.index')); ?>" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
<form action="<?php echo e(route('admin.why-us.store')); ?>" method="POST">
<?php echo csrf_field(); ?>
<div class="st-card">
  <div class="st-card-header"><h3>Point Details</h3></div>
  <div class="st-card-body">
    <div class="form-group"><label class="form-label-st">Title *</label><input type="text" name="title" class="form-control-st" required placeholder="e.g. Deep understanding of football ecosystem"></div>
    <div class="form-group"><label class="form-label-st">Description</label><textarea name="description" class="form-control-st" rows="3" placeholder="Optional longer explanation..."></textarea></div>
    <div class="row g-3 align-items-end">
      <div class="col-md-4"><div class="form-group mb-0"><label class="form-label-st">Order</label><input type="number" name="order" class="form-control-st" value="1"></div></div>
      <div class="col-md-4"><label class="form-check-st"><input type="checkbox" name="is_active" checked><span>Active (visible)</span></label></div>
      <div class="col-md-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Save Point</button></div>
    </div>
  </div>
</div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/why-us/create.blade.php ENDPATH**/ ?>