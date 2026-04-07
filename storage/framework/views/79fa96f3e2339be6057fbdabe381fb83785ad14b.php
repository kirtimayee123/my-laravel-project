<?php $__env->startSection('title', 'Add Project'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header">
  <h2>Add Project</h2>
  <a href="<?php echo e(route('admin.projects.index')); ?>" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<form action="<?php echo e(route('admin.projects.store')); ?>" method="POST" enctype="multipart/form-data">
<?php echo csrf_field(); ?>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card">
      <div class="st-card-header"><h3>Project Details</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Project Title *</label><input type="text" name="title" class="form-control-st" required placeholder="e.g. K3 Futsal Club"></div>
        <div class="row g-3">
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Badge Label</label><input type="text" name="badge" class="form-control-st" placeholder="Club / League / Venue..."></div></div>
          <div class="col-md-6"><div class="form-group"><label class="form-label-st">Badge Style</label><select name="badge_type" class="form-control-st"><option value="primary">Cyan (Default)</option><option value="red">Red</option></select></div></div>
        </div>
        <div class="form-group"><label class="form-label-st">Thumb Text (shown if no image)</label><input type="text" name="thumb_text" class="form-control-st" placeholder="CLUB NAME"></div>
        <div class="form-group"><label class="form-label-st">Thumbnail Image</label><input type="file" name="thumb_image" class="form-control-st" accept="image/*"></div>
        <div class="form-group"><label class="form-label-st">Short Description (shown on cards)</label><textarea name="short_desc" class="form-control-st" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label-st">Challenge</label><textarea name="challenge" class="form-control-st" rows="2" placeholder="What problem did the client have?"></textarea></div>
        <div class="form-group"><label class="form-label-st">Outcome</label><textarea name="outcome" class="form-control-st" rows="2" placeholder="What results were achieved?"></textarea></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Options</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Display Order</label><input type="number" name="order" class="form-control-st" value="1"></div>
        <div class="mb-3"><label class="form-check-st"><input type="checkbox" name="is_featured" checked><span>Featured (shown on homepage)</span></label></div>
        <label class="form-check-st"><input type="checkbox" name="is_active" checked><span>Active (visible)</span></label>
        <div class="mt-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Create Project</button></div>
      </div>
    </div>
  </div>
</div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/projects/create.blade.php ENDPATH**/ ?>