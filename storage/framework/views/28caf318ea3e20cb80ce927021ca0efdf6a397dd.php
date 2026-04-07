<?php $__env->startSection('title', 'Edit Service'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-header">
  <h2>Edit: <?php echo e($service->title); ?></h2>
  <a href="<?php echo e(route('admin.services.index')); ?>" class="btn-st secondary">
    <i class="fas fa-arrow-left"></i> Back
  </a>
</div>

<form action="<?php echo e(route('admin.services.update', $service)); ?>" method="POST" id="serviceEditForm">
  <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
  <div class="row g-3">
    <div class="col-lg-8">

      <div class="st-card mb-3">
        <div class="st-card-header"><h3>Service Details</h3></div>
        <div class="st-card-body">
          <div class="form-group">
            <label class="form-label-st">Title *</label>
            <input type="text" name="title" class="form-control-st" required value="<?php echo e($service->title); ?>">
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label-st">Icon (Emoji)</label>
                <input type="text" name="icon" class="form-control-st" value="<?php echo e($service->icon); ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label-st">For Whom</label>
                <input type="text" name="for_whom" class="form-control-st" value="<?php echo e($service->for_whom); ?>">
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label-st">Short Description</label>
            <textarea name="short_desc" class="form-control-st" rows="2"><?php echo e($service->short_desc); ?></textarea>
          </div>
          <div class="form-group">
            <label class="form-label-st">Full Description</label>
            <textarea name="full_desc" class="form-control-st" rows="4"><?php echo e($service->full_desc); ?></textarea>
          </div>
        </div>
      </div>

      <div class="st-card">
        <div class="st-card-header">
          <h3>Deliverables (<span id="deliverable-count"><?php echo e($service->deliverables->count()); ?></span>)</h3>
        </div>
        <div class="st-card-body">

          <div id="deliverables-list">
            <?php $__currentLoopData = $service->deliverables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="deliverable-item" data-id="<?php echo e($d->id); ?>" style="background:#0d0d0d;border:1px solid var(--dark-border);border-radius:6px;padding:12px 16px;margin-bottom:8px;display:flex;align-items:center;justify-content:space-between;gap:12px">
              <div>
                <div style="font-weight:600;font-size:0.9rem"><?php echo e($d->title); ?></div>
                <?php if($d->description): ?>
                  <div class="text-muted-st"><?php echo e($d->description); ?></div>
                <?php endif; ?>
              </div>
              <button type="button" class="btn-st danger sm"
                data-delete-url="<?php echo e(route('admin.deliverables.delete', $d)); ?>"
                onclick="deleteDeliverable(this)">
                <i class="fas fa-times"></i>
              </button>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>

          <hr class="divider-h">
          <p style="font-size:0.8rem;color:var(--muted);margin-bottom:12px">Add a new deliverable:</p>

          <div class="row g-2">
            <div class="col-5">
              <input type="text" id="new-deliverable-title" class="form-control-st" placeholder="Title">
            </div>
            <div class="col-5">
              <input type="text" id="new-deliverable-desc" class="form-control-st" placeholder="Description (optional)">
            </div>
            <div class="col-2">
              <button type="button" class="btn-st primary"
                style="width:100%;justify-content:center"
                id="add-deliverable-btn"
                data-url="<?php echo e(route('admin.services.deliverables.add', $service)); ?>">
                <i class="fas fa-plus"></i>
              </button>
            </div>
          </div>
          <div id="deliverable-msg" style="margin-top:8px;font-size:0.8rem;display:none;"></div>

        </div>
      </div>

    </div>

    <div class="col-lg-4">
      <div class="st-card">
        <div class="st-card-header"><h3>Options</h3></div>
        <div class="st-card-body">
          <div class="form-group">
            <label class="form-label-st">Display Order</label>
            <input type="number" name="order" class="form-control-st" value="<?php echo e($service->order); ?>">
          </div>
          <label class="form-check-st">
            <input type="checkbox" name="is_active" <?php echo e($service->is_active ? 'checked' : ''); ?>>
            <span>Active (visible)</span>
          </label>
          <div class="mt-4">
            <button type="submit" class="btn-st primary" style="width:100%;justify-content:center">
              <i class="fas fa-save"></i> Save Changes
            </button>
          </div>
        </div>
      </div>
    </div>

  </div>
</form>

<script>
var CSRF        = '<?php echo e(csrf_token()); ?>';
var DELETE_BASE = '<?php echo e(url("admin/deliverables")); ?>';

document.getElementById('add-deliverable-btn').addEventListener('click', function () {
    var url        = this.dataset.url;
    var titleInput = document.getElementById('new-deliverable-title');
    var descInput  = document.getElementById('new-deliverable-desc');
    var title      = titleInput.value.trim();
    var desc       = descInput.value.trim();

    if (!title) {
        showMsg('Title is required.', 'red');
        titleInput.focus();
        return;
    }

    var formData = new FormData();
    formData.append('_token', CSRF);
    formData.append('title', title);
    formData.append('description', desc);

    fetch(url, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: formData,
    })
    .then(function(res) {
        if (!res.ok) {
            return res.text().then(function(t) {
                console.error('Error:', res.status, t);
                throw new Error('Server error ' + res.status);
            });
        }
        return res.json();
    })
    .then(function(data) {
        if (data.success) {
            appendDeliverable(data.deliverable);
            titleInput.value = '';
            descInput.value  = '';
            updateCount(1);
            showMsg('Deliverable added!', 'green');
        } else {
            showMsg(data.message || 'Failed to add.', 'red');
        }
    })
    .catch(function(err) {
        console.error(err);
        showMsg(err.message || 'Network error.', 'red');
    });
});

function deleteDeliverable(btn) {
    if (!confirm('Delete this deliverable?')) return;
    var url  = btn.dataset.deleteUrl;
    var card = btn.closest('.deliverable-item');
    var fd   = new FormData();
    fd.append('_token', CSRF);
    fd.append('_method', 'DELETE');
    fetch(url, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: fd,
    })
    .then(function(res) {
        if (res.ok || res.redirected) {
            card.remove();
            updateCount(-1);
        } else {
            res.text().then(function(t) { console.error(t); });
            alert('Failed to delete.');
        }
    })
    .catch(function() { alert('Network error.'); });
}

function appendDeliverable(d) {
    var deleteUrl = DELETE_BASE + '/' + d.id;
    var list = document.getElementById('deliverables-list');
    var div  = document.createElement('div');
    div.className = 'deliverable-item';
    div.dataset.id = d.id;
    div.style.cssText = 'background:#0d0d0d;border:1px solid var(--dark-border);border-radius:6px;padding:12px 16px;margin-bottom:8px;display:flex;align-items:center;justify-content:space-between;gap:12px';
    div.innerHTML =
        '<div>' +
            '<div style="font-weight:600;font-size:0.9rem">' + escHtml(d.title) + '</div>' +
            (d.description ? '<div class="text-muted-st">' + escHtml(d.description) + '</div>' : '') +
        '</div>' +
        '<button type="button" class="btn-st danger sm" data-delete-url="' + deleteUrl + '" onclick="deleteDeliverable(this)">' +
            '<i class="fas fa-times"></i>' +
        '</button>';
    list.appendChild(div);
}

function updateCount(delta) {
    var el = document.getElementById('deliverable-count');
    el.textContent = parseInt(el.textContent) + delta;
}

function showMsg(text, color) {
    var msg = document.getElementById('deliverable-msg');
    msg.textContent  = text;
    msg.style.color  = color;
    msg.style.display = 'block';
    setTimeout(function() { msg.style.display = 'none'; }, 3000);
}

function escHtml(str) {
    return String(str)
        .replace(/&/g,'&amp;')
        .replace(/</g,'&lt;')
        .replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;');
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/services/edit.blade.php ENDPATH**/ ?>