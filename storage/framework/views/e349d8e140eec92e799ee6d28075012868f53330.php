<?php $__env->startSection('title', 'Enquiry Detail'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header">
  <h2>Enquiry from <?php echo e($enquiry->name); ?></h2>
  <a href="<?php echo e(route('admin.enquiries.index')); ?>" class="btn-st secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="st-card mb-3">
      <div class="st-card-header"><h3>Message</h3></div>
      <div class="st-card-body">
        <p style="color:var(--white);line-height:1.8;font-size:0.95rem"><?php echo e($enquiry->message ?? "No message provided."); ?></p>
      </div>
    </div>
    <div class="st-card">
      <div class="st-card-header"><h3>Update Status</h3></div>
      <div class="st-card-body">
        <form action="<?php echo e(route('admin.enquiries.status', $enquiry)); ?>" method="POST"><?php echo csrf_field(); ?>
          <div class="row g-3 align-items-end">
            <div class="col-md-4"><div class="form-group mb-0"><label class="form-label-st">Status</label><select name="status" class="form-control-st"><option value="new" <?php echo e($enquiry->status==="new"?"selected":""); ?>>New</option><option value="in_progress" <?php echo e($enquiry->status==="in_progress"?"selected":""); ?>>In Progress</option><option value="resolved" <?php echo e($enquiry->status==="resolved"?"selected":""); ?>>Resolved</option><option value="spam" <?php echo e($enquiry->status==="spam"?"selected":""); ?>>Spam</option></select></div></div>
            <div class="col-md-6"><div class="form-group mb-0"><label class="form-label-st">Admin Notes</label><input type="text" name="admin_notes" class="form-control-st" value="<?php echo e($enquiry->admin_notes); ?>" placeholder="Internal notes..."></div></div>
            <div class="col-md-2"><button type="submit" class="btn-st primary" style="width:100%;justify-content:center">Save</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Contact Info</h3></div>
      <div class="st-card-body">
        <div style="margin-bottom:14px"><div class="text-muted-st" style="margin-bottom:3px">Name</div><div style="font-weight:600"><?php echo e($enquiry->name); ?></div></div>
        <div style="margin-bottom:14px"><div class="text-muted-st" style="margin-bottom:3px">Email</div><a href="mailto:<?php echo e($enquiry->email); ?>" style="color:var(--accent)"><?php echo e($enquiry->email); ?></a></div>
        <div style="margin-bottom:14px"><div class="text-muted-st" style="margin-bottom:3px">Phone</div><div><?php echo e($enquiry->phone ?? "—"); ?></div></div>
        <div style="margin-bottom:14px"><div class="text-muted-st" style="margin-bottom:3px">Service Requested</div><div><?php echo e($enquiry->service ?? "—"); ?></div></div>
        <div style="margin-bottom:14px"><div class="text-muted-st" style="margin-bottom:3px">Status</div><span class="badge-st <?php echo e($enquiry->status); ?>"><?php echo e(ucfirst(str_replace("_"," ",$enquiry->status))); ?></span></div>
        <div><div class="text-muted-st" style="margin-bottom:3px">Received</div><div><?php echo e($enquiry->created_at->format("d M Y, h:i A")); ?></div></div>
        <hr class="divider-h">
        <a href="mailto:<?php echo e($enquiry->email); ?>" class="btn-st primary" style="width:100%;justify-content:center;margin-bottom:8px"><i class="fas fa-envelope"></i> Reply via Email</a>
        <?php if($enquiry->phone): ?><a href="https://wa.me/91<?php echo e(preg_replace('/[^0-9]/', '', $enquiry->phone)); ?>" target="_blank" class="btn-st secondary" style="width:100%;justify-content:center"><i class="fab fa-whatsapp"></i> WhatsApp</a><?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/enquiries/show.blade.php ENDPATH**/ ?>