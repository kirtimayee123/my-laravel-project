<?php $__env->startSection('title', 'New Post'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>New Blog Post</h2><a href="<?php echo e(route('admin.posts.index')); ?>" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
<form action="<?php echo e(route('admin.posts.store')); ?>" method="POST" enctype="multipart/form-data">
<?php echo csrf_field(); ?>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card">
      <div class="st-card-header"><h3>Post Content</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Title *</label><input type="text" name="title" class="form-control-st" required placeholder="Post title"></div>
        <div class="form-group"><label class="form-label-st">Excerpt *</label><textarea name="excerpt" class="form-control-st" rows="3" required placeholder="Short summary shown on listing page..."></textarea></div>
        <div class="form-group"><label class="form-label-st">Full Content (HTML supported)</label><textarea name="content" class="form-control-st" rows="14" placeholder="<p>Article content here...</p>"></textarea></div>
        <div class="form-group"><label class="form-label-st">Featured Image</label><input type="file" name="featured_image" class="form-control-st" accept="image/*"></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Post Options</h3></div>
      <div class="st-card-body">
        <div class="form-group"><label class="form-label-st">Category</label><input type="text" name="category" class="form-control-st" placeholder="Sports Business" value="Sports Business"></div>
        <div class="form-group"><label class="form-label-st">Read Time</label><input type="text" name="read_time" class="form-control-st" value="5 min read"></div>
        <div class="form-group"><label class="form-label-st">Icon (Emoji)</label><input type="text" name="icon" class="form-control-st" value="📰"></div>
        <div class="form-group"><label class="form-label-st">Order</label><input type="number" name="order" class="form-control-st" value="1"></div>
        <div class="mb-3"><label class="form-check-st"><input type="checkbox" name="is_featured"><span>Featured post</span></label></div>
        <label class="form-check-st"><input type="checkbox" name="is_active" checked><span>Published (visible)</span></label>
        <div class="mt-4"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center"><i class="fas fa-save"></i> Publish Post</button></div>
      </div>
    </div>
  </div>
</div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/posts/create.blade.php ENDPATH**/ ?>