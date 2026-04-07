<?php $__env->startSection('title', 'Enquiries'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header"><h2>Enquiries</h2></div>

<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
  <a href="<?php echo e(route('admin.enquiries.index')); ?>" class="btn-st <?php echo e(!request('status') ? 'primary' : 'secondary'); ?> sm">All (<?php echo e($counts['all']); ?>)</a>
  <a href="<?php echo e(route('admin.enquiries.index', ['status' => 'new'])); ?>" class="btn-st <?php echo e(request('status')=='new' ? 'primary' : 'secondary'); ?> sm">New (<?php echo e($counts['new']); ?>)</a>
  <a href="<?php echo e(route('admin.enquiries.index', ['status' => 'in_progress'])); ?>" class="btn-st <?php echo e(request('status')=='in_progress' ? 'primary' : 'secondary'); ?> sm">In Progress (<?php echo e($counts['in_progress']); ?>)</a>
  <a href="<?php echo e(route('admin.enquiries.index', ['status' => 'resolved'])); ?>" class="btn-st <?php echo e(request('status')=='resolved' ? 'primary' : 'secondary'); ?> sm">Resolved (<?php echo e($counts['resolved']); ?>)</a>
  <a href="<?php echo e(route('admin.enquiries.index', ['status' => 'spam'])); ?>" class="btn-st <?php echo e(request('status')=='spam' ? 'primary' : 'secondary'); ?> sm">Spam (<?php echo e($counts['spam']); ?>)</a>
</div>

<div class="st-card">
  <table class="st-table">
    <thead><tr><th>Name</th><th>Contact</th><th>Service</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
      <?php $__currentLoopData = $enquiries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><div style="font-weight:600"><?php echo e($e->name); ?></div></td>
        <td><div class="text-muted-st"><?php echo e($e->email); ?></div><div class="text-muted-st"><?php echo e($e->phone); ?></div></td>
        <td class="text-muted-st"><?php echo e($e->service ?? "—"); ?></td>
        <td><span class="badge-st <?php echo e($e->status); ?>"><?php echo e(ucfirst(str_replace("_"," ",$e->status))); ?></span></td>
        <td class="text-muted-st"><?php echo e($e->created_at->format("d M Y")); ?></td>
        <td><div style="display:flex;gap:6px">
          <a href="<?php echo e(route("admin.enquiries.show", $e)); ?>" class="btn-st secondary sm">View</a>
          <form id="de<?php echo e($e->id); ?>" action="<?php echo e(route("admin.enquiries.destroy", $e)); ?>" method="POST" style="display:inline"><?php echo csrf_field(); ?> <?php echo method_field("DELETE"); ?><button type="button" onclick="confirmDelete('de<?php echo e($e->id); ?>')" class="btn-st danger sm"><i class="fas fa-trash"></i></button></form>
        </div></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php if($enquiries->isEmpty()): ?><tr><td colspan="6" style="text-align:center;color:var(--muted);padding:32px">No enquiries found.</td></tr><?php endif; ?>
    </tbody>
  </table>
  <div style="padding:16px 24px"><?php echo e($enquiries->withQueryString()->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/enquiries/index.blade.php ENDPATH**/ ?>