<?php $__env->startSection('title', 'Edit Post'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>Edit Post</h2><a href="<?php echo e(route('admin.posts.index')); ?>" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
<form action="<?php echo e(route('admin.posts.update', $post)); ?>" method="POST" enctype="multipart/form-data">
<?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card">
      <div class="st-card-header"><h3>Post Content</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Title *</label><input type="text" name="title" class="form-control-st" required value="<?php echo e($post->title); ?>"></div>
        <div class="form-group"><label class="form-label-st">Excerpt *</label><textarea name="excerpt" class="form-control-st" rows="3" required><?php echo e($post->excerpt); ?></textarea></div>
        <div class="form-group"><label class="form-label-st">Full Content (HTML supported)</label><textarea name="content" class="form-control-st" rows="14"><?php echo e($post->content); ?></textarea></div>
        <?php if($post->featured_image): ?><div style="margin-bottom:10px"><img src="<?php echo e(asset('storage/'.$post->featured_image)); ?>" style="height:80px;border-radius:4px;border:1px solid var(--dark-border)"></div><?php endif; ?>
        <div class="form-group"><label class="form-label-st">New Featured Image</label><input type="file" name="featured_image" class="form-control-st" accept="image/*"></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Post Options</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Category</label><input type="text" name="category" class="form-control-st" value="<?php echo e($post->category); ?>"></div>
        <div class="form-group"><label class="form-label-st">Read Time</label><input type="text" name="read_time" class="form-control-st" value="<?php echo e($post->read_time); ?>"></div>
        <div class="form-group"><label class="form-label-st">Icon (Emoji)</label><input type="text" name="icon" class="form-control-st" value="<?php echo e($post->icon); ?>"></div>
        <div class="form-group"><label class="form-label-st">Order</label><input type="number" name="order" class="form-control-st" value="<?php echo e($post->order); ?>"></div>
        <div class="mb-3"><label class="form-check-st"><input type="checkbox" name="is_featured" <?php echo e($post->is_featured?"checked":""); ?>><span>Featured post</span></label></div>
        <label class="form-check-st"><input type="checkbox" name="is_active" <?php echo e($post->is_active?"checked":""); ?>><span>Published (visible)</span></label>
        <div class="mt-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Save Changes</button></div>
      </div>
    </div>
  </div>
</div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/posts/edit.blade.php ENDPATH**/ ?>