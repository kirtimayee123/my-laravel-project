<?php $__env->startSection('title', 'Team Members'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>Team Members</h2><a href="<?php echo e(route('admin.team.create')); ?>" class="btn-st primary"><i class="fas fa-plus"></i> Add Member</a></div>
<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Photo</th><th>Name</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php $__currentLoopData = $team; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><?php if($m->photo): ?><img src="<?php echo e(asset('storage/'.$m->photo)); ?>" style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:1px solid var(--dark-border)"><?php else: ?><div style="width:40px;height:40px;border-radius:50%;background:rgba(0,229,255,0.1);display:flex;align-items:center;justify-content:center;color:var(--accent);font-size:1rem"><i class="fas fa-user"></i></div><?php endif; ?></td>
        <td style="font-weight:600"><?php echo e($m->name); ?></td>
        <td class="text-muted-st"><?php echo e($m->role); ?></td>
        <td><span class="badge-st <?php echo e($m->is_active ? "active" : "inactive"); ?>"><?php echo e($m->is_active ? "Active" : "Hidden"); ?></span></td>
        <td><div style="display:flex;gap:6px">
          <a href="<?php echo e(route("admin.team.edit", $m)); ?>" class="btn-st secondary sm"><i class="fas fa-edit"></i></a>
          <form action="<?php echo e(route("admin.team.toggle", $m)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?><button class="btn-st warning sm"><i class="fas fa-eye"></i></button></form>
          <form id="dtm<?php echo e($m->id); ?>" action="<?php echo e(route("admin.team.destroy", $m)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?> <?php echo method_field("DELETE"); ?><button type="button" onclick="confirmDelete('dtm<?php echo e($m->id); ?>')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/team/index.blade.php ENDPATH**/ ?>