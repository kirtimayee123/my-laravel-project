<?php $__env->startSection('title', 'Edit Project'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-header">
  <h2>Edit: <?php echo e($project->title); ?></h2>
  <a href="<?php echo e(route('admin.projects.index')); ?>" class="btn-st secondary">
    <i class="fas fa-arrow-left"></i> Back
  </a>
</div>

<div class="row g-3">

  
  <div class="col-lg-8">

    
    <form action="<?php echo e(route('admin.projects.update', $project)); ?>" method="POST" enctype="multipart/form-data" id="projectEditForm">
      <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
      <div class="st-card mb-3">
        <div class="st-card-header"><h3>Project Details</h3></div>
        <div class="st-card-body">
          <div class="form-group">
            <label class="form-label-st">Title *</label>
            <input type="text" name="title" class="form-control-st" required value="<?php echo e($project->title); ?>">
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label-st">Badge Label</label>
                <input type="text" name="badge" class="form-control-st" value="<?php echo e($project->badge); ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label-st">Badge Style</label>
                <select name="badge_type" class="form-control-st">
                  <option value="primary" <?php echo e($project->badge_type === 'primary' ? 'selected' : ''); ?>>Cyan</option>
                  <option value="red" <?php echo e($project->badge_type === 'red' ? 'selected' : ''); ?>>Red</option>
                </select>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label-st">Thumb Text</label>
            <input type="text" name="thumb_text" class="form-control-st" value="<?php echo e($project->thumb_text); ?>">
          </div>
          <?php if($project->thumb_image): ?>
            <div style="margin-bottom:10px">
              <img src="<?php echo e(asset('storage/'.$project->thumb_image)); ?>" style="height:80px;border-radius:4px;border:1px solid var(--dark-border)">
            </div>
          <?php endif; ?>
          <div class="form-group">
            <label class="form-label-st">New Thumbnail Image</label>
            <input type="file" name="thumb_image" class="form-control-st" accept="image/*">
          </div>
          <div class="form-group">
            <label class="form-label-st">Short Description</label>
            <textarea name="short_desc" class="form-control-st" rows="2"><?php echo e($project->short_desc); ?></textarea>
          </div>
          <div class="form-group">
            <label class="form-label-st">Challenge</label>
            <textarea name="challenge" class="form-control-st" rows="2"><?php echo e($project->challenge); ?></textarea>
          </div>
          <div class="form-group">
            <label class="form-label-st">Outcome</label>
            <textarea name="outcome" class="form-control-st" rows="2"><?php echo e($project->outcome); ?></textarea>
          </div>
        </div>
      </div>
    </form>
    

    
    <div class="st-card">
      <div class="st-card-header">
        <h3>Tags / What We Did (<span id="tag-count"><?php echo e($project->tags->count()); ?></span>)</h3>
      </div>
      <div class="st-card-body">

        <div id="tags-list" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px">
          <?php $__currentLoopData = $project->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="tag-item" data-id="<?php echo e($tag->id); ?>" style="background:#0d0d0d;border:1px solid var(--dark-border);border-radius:4px;padding:6px 12px;display:flex;align-items:center;gap:8px">
            <span style="font-size:0.85rem"><?php echo e($tag->tag); ?></span>
            <button type="button"
              style="background:none;border:none;color:var(--danger);cursor:pointer;font-size:0.8rem;padding:0"
              data-delete-url="<?php echo e(route('admin.tags.delete', $tag)); ?>"
              onclick="deleteTag(this)">
              <i class="fas fa-times"></i>
            </button>
          </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <hr class="divider-h">
        <p style="font-size:0.8rem;color:var(--muted);margin-bottom:12px">Add a new tag:</p>

        <div style="display:flex;gap:8px">
          <input type="text" id="new-tag-input" class="form-control-st" placeholder="e.g. Social Media" style="flex:1">
          <button type="button" class="btn-st primary"
            id="add-tag-btn"
            data-url="<?php echo e(route('admin.projects.tags.add', $project)); ?>">
            <i class="fas fa-plus"></i> Add
          </button>
        </div>
        <div id="tag-msg" style="margin-top:8px;font-size:0.8rem;display:none;"></div>

      </div>
    </div>
    

  </div>

  
  <div class="col-lg-4">
    <div class="st-card">
      <div class="st-card-header"><h3>Options</h3></div>
      <div class="st-card-body">
        <div class="form-group">
          <label class="form-label-st">Display Order</label>
          <input type="number" name="order" form="projectEditForm" class="form-control-st" value="<?php echo e($project->order); ?>">
        </div>
        <div class="mb-3">
          <label class="form-check-st">
            <input type="checkbox" name="is_featured" form="projectEditForm" <?php echo e($project->is_featured ? 'checked' : ''); ?>>
            <span>Featured (homepage)</span>
          </label>
        </div>
        <label class="form-check-st">
          <input type="checkbox" name="is_active" form="projectEditForm" <?php echo e($project->is_active ? 'checked' : ''); ?>>
          <span>Active (visible)</span>
        </label>
        <div class="mt-4">
          <button type="submit" form="projectEditForm" class="btn-st primary" style="width:100%;justify-content:center">
            <i class="fas fa-save"></i> Save Changes
          </button>
        </div>
      </div>
    </div>
  </div>

</div>

<script>
var CSRF         = '<?php echo e(csrf_token()); ?>';
var TAG_DEL_BASE = '<?php echo e(url("admin/tags")); ?>';

// ── ADD TAG ─────────────────────────────────────────────────────────
document.getElementById('add-tag-btn').addEventListener('click', function () {
    var url      = this.dataset.url;
    var tagInput = document.getElementById('new-tag-input');
    var tag      = tagInput.value.trim();

    if (!tag) {
        showTagMsg('Tag is required.', 'red');
        tagInput.focus();
        return;
    }

    var formData = new FormData();
    formData.append('_token', CSRF);
    formData.append('tag', tag);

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
            appendTag(data.tag);
            tagInput.value = '';
            updateTagCount(1);
            showTagMsg('Tag added!', 'green');
        } else {
            showTagMsg(data.message || 'Failed to add.', 'red');
        }
    })
    .catch(function(err) {
        console.error(err);
        showTagMsg(err.message || 'Network error.', 'red');
    });
});

// ── DELETE TAG ───────────────────────────────────────────────────────
function deleteTag(btn) {
    if (!confirm('Delete this tag?')) return;
    var url  = btn.dataset.deleteUrl;
    var item = btn.closest('.tag-item');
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
            item.remove();
            updateTagCount(-1);
        } else {
            res.text().then(function(t) { console.error(t); });
            alert('Failed to delete.');
        }
    })
    .catch(function() { alert('Network error.'); });
}

// ── HELPERS ──────────────────────────────────────────────────────────
function appendTag(t) {
    var deleteUrl = TAG_DEL_BASE + '/' + t.id;
    var list = document.getElementById('tags-list');
    var div  = document.createElement('div');
    div.className = 'tag-item';
    div.dataset.id = t.id;
    div.style.cssText = 'background:#0d0d0d;border:1px solid var(--dark-border);border-radius:4px;padding:6px 12px;display:flex;align-items:center;gap:8px';
    div.innerHTML =
        '<span style="font-size:0.85rem">' + escHtml(t.tag) + '</span>' +
        '<button type="button" style="background:none;border:none;color:var(--danger);cursor:pointer;font-size:0.8rem;padding:0" data-delete-url="' + deleteUrl + '" onclick="deleteTag(this)">' +
            '<i class="fas fa-times"></i>' +
        '</button>';
    list.appendChild(div);
}

function updateTagCount(delta) {
    var el = document.getElementById('tag-count');
    el.textContent = parseInt(el.textContent) + delta;
}

function showTagMsg(text, color) {
    var msg = document.getElementById('tag-msg');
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
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/projects/edit.blade.php ENDPATH**/ ?>