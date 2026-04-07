<?php $__env->startSection('title', 'Add Testimonial'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>Add Testimonial</h2><a href="<?php echo e(route('admin.testimonials.index')); ?>" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
<form action="<?php echo e(route('admin.testimonials.store')); ?>" method="POST">
<?php echo csrf_field(); ?>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card">
      <div class="st-card-header"><h3>Testimonial</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Content *</label><textarea name="content" class="form-control-st" rows="4" required placeholder="What the client said..."></textarea></div>
        <div class="row g-3">
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Author Name *</label><input type="text" name="author" class="form-control-st" required placeholder="John Doe"></div></div>
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Role / Company</label><input type="text" name="role" class="form-control-st" placeholder="Club Director, William FC"></div></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Options</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Order</label><input type="number" name="order" class="form-control-st" value="1"></div>
        <div class="mb-3"><label class="form-check-st"><input type="checkbox" name="is_featured"><span>Featured (homepage)</span></label></div>
        <label class="form-check-st"><input type="checkbox" name="is_active" checked><span>Active (visible)</span></label>
        <div class="mt-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Save</button></div>
      </div>
    </div>
  </div>
</div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/testimonials/create.blade.php ENDPATH**/ ?>