<?php $__env->startSection('title', 'Add Team Member'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>Add Team Member</h2><a href="<?php echo e(route('admin.team.index')); ?>" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
<form action="<?php echo e(route('admin.team.store')); ?>" method="POST" enctype="multipart/form-data">
<?php echo csrf_field(); ?>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card">
      <div class="st-card-header"><h3>Member Details</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Name *</label><input type="text" name="name" class="form-control-st" required placeholder="Full name"></div>
        <div class="form-group"><label class="form-label-st">Role / Title</label><input type="text" name="role" class="form-control-st" placeholder="e.g. Founder & CEO"></div>
        <div class="form-group"><label class="form-label-st">Bio</label><textarea name="bio" class="form-control-st" rows="4" placeholder="Short biography..."></textarea></div>
        <div class="form-group"><label class="form-label-st">Photo</label><input type="file" name="photo" class="form-control-st" accept="image/*"></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Options</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Order</label><input type="number" name="order" class="form-control-st" value="1"></div>
        <label class="form-check-st"><input type="checkbox" name="is_active" checked><span>Active (visible)</span></label>
        <div class="mt-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Add Member</button></div>
      </div>
    </div>
  </div>
</div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/team/create.blade.php ENDPATH**/ ?>