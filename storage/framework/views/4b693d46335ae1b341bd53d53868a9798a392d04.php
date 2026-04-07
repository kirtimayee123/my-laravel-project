<?php $__env->startSection('title', 'Add Service'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header">
  <h2>Add Service</h2>
  <a href="<?php echo e(route('admin.services.index')); ?>" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<form action="<?php echo e(route('admin.services.store')); ?>" method="POST">
<?php echo csrf_field(); ?>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card">
      <div class="st-card-header"><h3>Service Details</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Title *</label><input type="text" name="title" class="form-control-st" required placeholder="e.g. Sports Marketing & Campaigns"></div>
        <div class="row g-3">
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Icon (Emoji)</label><input type="text" name="icon" class="form-control-st" placeholder="📣" value="⚽"></div></div>
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">For Whom</label><input type="text" name="for_whom" class="form-control-st" placeholder="Clubs, Academies..."></div></div>
        </div>
        <div class="form-group"><label class="form-label-st">Short Description (cards/homepage)</label><textarea name="short_desc" class="form-control-st" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label-st">Full Description (services page)</label><textarea name="full_desc" class="form-control-st" rows="4"></textarea></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Options</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Display Order</label><input type="number" name="order" class="form-control-st" value="1" min="1"></div>
        <label class="form-check-st"><input type="checkbox" name="is_active" checked><span>Active (visible on website)</span></label>
        <div class="mt-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Create Service</button></div>
      </div>
    </div>
  </div>
</div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/services/create.blade.php ENDPATH**/ ?>