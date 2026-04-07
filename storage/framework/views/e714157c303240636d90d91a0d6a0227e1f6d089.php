<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $__env->yieldContent('title', 'Admin'); ?> — Slide Tackle Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--accent:#00e5ff;--accent2:#ff3d00;--black:#0a0a0a;--dark:#0f0f0f;--dark-card:#161616;--dark-border:#222222;--sidebar:#111111;--white:#f0f0f0;--muted:#777777;--success:#22c55e;--warning:#f59e0b;--danger:#ef4444;}
    *{box-sizing:border-box;margin:0;padding:0;}
    body{background:var(--dark);color:var(--white);font-family:'Barlow',sans-serif;font-size:14px;display:flex;min-height:100vh;}

    /* SIDEBAR */
    .sidebar{width:240px;min-width:240px;background:var(--sidebar);border-right:1px solid var(--dark-border);display:flex;flex-direction:column;position:fixed;top:0;left:0;bottom:0;z-index:100;overflow-y:auto;}
    .sidebar-logo{padding:24px 20px;border-bottom:1px solid var(--dark-border);}
    .sidebar-logo .logo{font-family:'Bebas Neue',sans-serif;font-size:1.6rem;color:var(--white);letter-spacing:0.05em;display:block;}
    .sidebar-logo .logo span{color:var(--accent);}
    .sidebar-logo small{display:block;font-size:0.65rem;letter-spacing:0.18em;text-transform:uppercase;color:var(--muted);margin-top:2px;}
    .nav-section{padding:20px 0 8px;border-bottom:1px solid var(--dark-border);}
    .nav-section:last-child{border-bottom:none;}
    .nav-section-label{font-size:0.62rem;font-weight:700;letter-spacing:0.2em;text-transform:uppercase;color:var(--muted);padding:0 20px;margin-bottom:6px;}
    .nav-item{display:flex;align-items:center;gap:10px;padding:10px 20px;color:var(--muted);font-size:0.85rem;font-weight:500;text-decoration:none;transition:all 0.2s;border-left:2px solid transparent;white-space:nowrap;}
    .nav-item:hover{color:var(--white);background:rgba(255,255,255,0.04);}
    .nav-item.active{color:var(--accent);border-left-color:var(--accent);background:rgba(0,229,255,0.06);}
    .nav-item i{width:16px;text-align:center;font-size:0.85rem;}
    .nav-badge{margin-left:auto;background:var(--accent2);color:#fff;font-size:0.6rem;font-weight:700;padding:2px 7px;border-radius:10px;}

    /* MAIN */
    .main-wrap{margin-left:240px;flex:1;display:flex;flex-direction:column;}
    .topbar{background:var(--sidebar);border-bottom:1px solid var(--dark-border);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
    .topbar-title{font-family:'Bebas Neue',sans-serif;font-size:1.3rem;letter-spacing:0.06em;color:var(--white);}
    .topbar-right{display:flex;align-items:center;gap:16px;}
    .admin-name{font-size:0.85rem;color:var(--muted);}
    .admin-name strong{color:var(--white);}
    .btn-logout{background:transparent;border:1px solid var(--dark-border);color:var(--muted);border-radius:4px;padding:6px 14px;font-size:0.78rem;letter-spacing:0.08em;text-transform:uppercase;cursor:pointer;transition:all 0.2s;text-decoration:none;}
    .btn-logout:hover{border-color:var(--accent2);color:var(--accent2);}
    .main-content{padding:28px;flex:1;}

    /* ALERTS */
    .alert-st{padding:12px 16px;border-radius:6px;margin-bottom:20px;font-size:0.88rem;display:flex;align-items:center;gap:10px;}
    .alert-st.success{background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.3);color:var(--success);}
    .alert-st.error{background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:var(--danger);}

    /* CARDS */
    .st-card{background:var(--dark-card);border:1px solid var(--dark-border);border-radius:8px;overflow:hidden;}
    .st-card-header{padding:18px 24px;border-bottom:1px solid var(--dark-border);display:flex;align-items:center;justify-content:space-between;}
    .st-card-header h3{font-family:'Bebas Neue',sans-serif;font-size:1.1rem;letter-spacing:0.06em;color:var(--white);margin:0;}
    .st-card-body{padding:24px;}

    /* TABLES */
    .st-table{width:100%;border-collapse:collapse;}
    .st-table th{padding:10px 16px;text-align:left;font-size:0.68rem;font-weight:700;letter-spacing:0.18em;text-transform:uppercase;color:var(--muted);border-bottom:1px solid var(--dark-border);}
    .st-table td{padding:14px 16px;border-bottom:1px solid rgba(255,255,255,0.04);vertical-align:middle;color:var(--white);font-size:0.88rem;}
    .st-table tr:last-child td{border-bottom:none;}
    .st-table tr:hover td{background:rgba(255,255,255,0.02);}

    /* BADGES */
    .badge-st{display:inline-flex;align-items:center;padding:3px 10px;border-radius:4px;font-size:0.68rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;}
    .badge-st.active{background:rgba(34,197,94,0.12);color:var(--success);border:1px solid rgba(34,197,94,0.25);}
    .badge-st.inactive{background:rgba(239,68,68,0.12);color:var(--danger);border:1px solid rgba(239,68,68,0.25);}
    .badge-st.new{background:rgba(0,229,255,0.12);color:var(--accent);border:1px solid rgba(0,229,255,0.25);}
    .badge-st.progress{background:rgba(245,158,11,0.12);color:var(--warning);border:1px solid rgba(245,158,11,0.25);}
    .badge-st.resolved{background:rgba(34,197,94,0.12);color:var(--success);border:1px solid rgba(34,197,94,0.25);}
    .badge-st.spam{background:rgba(239,68,68,0.12);color:var(--danger);border:1px solid rgba(239,68,68,0.25);}
    .badge-st.featured{background:rgba(255,61,0,0.12);color:var(--accent2);border:1px solid rgba(255,61,0,0.25);}

    /* BUTTONS */
    .btn-st{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:5px;font-size:0.78rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;text-decoration:none;cursor:pointer;border:none;transition:all 0.2s;white-space:nowrap;}
    .btn-st.primary{background:var(--accent);color:var(--black);}
    .btn-st.primary:hover{background:transparent;color:var(--accent);border:1px solid var(--accent);padding:7px 15px;}
    .btn-st.secondary{background:transparent;border:1px solid var(--dark-border);color:var(--muted);}
    .btn-st.secondary:hover{border-color:var(--accent);color:var(--accent);}
    .btn-st.danger{background:transparent;border:1px solid rgba(239,68,68,0.3);color:var(--danger);}
    .btn-st.danger:hover{background:rgba(239,68,68,0.1);}
    .btn-st.warning{background:transparent;border:1px solid rgba(245,158,11,0.3);color:var(--warning);}
    .btn-st.warning:hover{background:rgba(245,158,11,0.1);}
    .btn-st.sm{padding:5px 12px;font-size:0.7rem;}

    /* FORMS */
    .form-group{margin-bottom:20px;}
    .form-label-st{display:block;font-size:0.72rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:6px;}
    .form-control-st{width:100%;background:#0d0d0d;border:1px solid var(--dark-border);border-radius:5px;padding:10px 14px;color:var(--white);font-size:0.9rem;font-family:'Barlow',sans-serif;outline:none;transition:border-color 0.2s;}
    .form-control-st:focus{border-color:var(--accent);box-shadow:0 0 0 2px rgba(0,229,255,0.08);}
    .form-control-st::placeholder{color:#444;}
    select.form-control-st option{background:var(--dark);}
    textarea.form-control-st{resize:vertical;min-height:100px;}
    .form-check-st{display:flex;align-items:center;gap:10px;cursor:pointer;}
    .form-check-st input{width:16px;height:16px;accent-color:var(--accent);cursor:pointer;}
    .form-check-st span{font-size:0.85rem;color:var(--muted);}

    /* STAT CARDS */
    .stat-card{background:var(--dark-card);border:1px solid var(--dark-border);border-radius:8px;padding:24px;position:relative;overflow:hidden;}
    .stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;}
    .stat-card.cyan::before{background:linear-gradient(90deg,var(--accent),transparent);}
    .stat-card.red::before{background:linear-gradient(90deg,var(--accent2),transparent);}
    .stat-card.green::before{background:linear-gradient(90deg,var(--success),transparent);}
    .stat-card.yellow::before{background:linear-gradient(90deg,var(--warning),transparent);}
    .stat-number{font-family:'Bebas Neue',sans-serif;font-size:2.5rem;line-height:1;margin-bottom:4px;}
    .stat-label{font-size:0.72rem;font-weight:700;letter-spacing:0.15em;text-transform:uppercase;color:var(--muted);}

    /* PAGE HEADER */
    .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;}
    .page-header h2{font-family:'Bebas Neue',sans-serif;font-size:1.8rem;letter-spacing:0.05em;margin:0;}

    /* MISC */
    .text-muted-st{color:var(--muted);font-size:0.82rem;}
    .divider-h{border:none;border-top:1px solid var(--dark-border);margin:20px 0;}
    .icon-box{width:36px;height:36px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;background:rgba(0,229,255,0.08);border:1px solid rgba(0,229,255,0.15);}
  </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="logo">SLIDE<span>TACKLE</span></a>
    <small>Admin Panel</small>
  </div>

  <nav style="flex:1">
    <div class="nav-section">
      <div class="nav-section-label">Overview</div>
      <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
        <i class="fas fa-tachometer-alt"></i> Dashboard
      </a>
    </div>

    <div class="nav-section">
      <div class="nav-section-label">Website Content</div>
      <a href="<?php echo e(route('admin.services.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.services*') ? 'active' : ''); ?>">
        <i class="fas fa-concierge-bell"></i> Services
      </a>
      <a href="<?php echo e(route('admin.projects.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.projects*') ? 'active' : ''); ?>">
        <i class="fas fa-briefcase"></i> Projects / Work
      </a>
      <a href="<?php echo e(route('admin.clients.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.clients*') ? 'active' : ''); ?>">
        <i class="fas fa-users"></i> Clients
      </a>
      <a href="<?php echo e(route('admin.testimonials.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.testimonials*') ? 'active' : ''); ?>">
        <i class="fas fa-quote-left"></i> Testimonials
      </a>
      <a href="<?php echo e(route('admin.posts.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.posts*') ? 'active' : ''); ?>">
        <i class="fas fa-newspaper"></i> Blog / Insights
      </a>
    </div>

    <div class="nav-section">
      <div class="nav-section-label">Homepage Sections</div>
      <a href="<?php echo e(route('admin.why-us.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.why-us*') ? 'active' : ''); ?>">
        <i class="fas fa-check-circle"></i> Why Us Points
      </a>
      <a href="<?php echo e(route('admin.process.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.process*') ? 'active' : ''); ?>">
        <i class="fas fa-list-ol"></i> Process Steps
      </a>
      <a href="<?php echo e(route('admin.team.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.team*') ? 'active' : ''); ?>">
        <i class="fas fa-user-tie"></i> Team Members
      </a>
    </div>

    <div class="nav-section">
      <div class="nav-section-label">Enquiries</div>
      <a href="<?php echo e(route('admin.enquiries.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.enquiries*') ? 'active' : ''); ?>">
        <i class="fas fa-envelope"></i> All Enquiries
        <?php $newCount = \App\Models\Enquiry::where('status','new')->count(); ?>
        <?php if($newCount > 0): ?><span class="nav-badge"><?php echo e($newCount); ?></span><?php endif; ?>
      </a>
    </div>

    <div class="nav-section">
      <div class="nav-section-label">Configuration</div>
      <a href="<?php echo e(route('admin.settings')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.settings*') ? 'active' : ''); ?>">
        <i class="fas fa-cog"></i> Site Settings
      </a>
      <a href="<?php echo e(route('home')); ?>" target="_blank" class="nav-item">
        <i class="fas fa-external-link-alt"></i> View Website
      </a>
    </div>
  </nav>

  <div style="padding:20px;border-top:1px solid var(--dark-border)">
    <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <button type="submit" class="btn-st danger" style="width:100%;justify-content:center"><i class="fas fa-sign-out-alt"></i> Logout</button>
    </form>
  </div>
</aside>

<!-- MAIN -->
<div class="main-wrap">
  <header class="topbar">
    <span class="topbar-title"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></span>
    <div class="topbar-right">
      <span class="admin-name">Hello, <strong><?php echo e(session('admin_name', 'Admin')); ?></strong></span>
      <a href="<?php echo e(route('admin.settings')); ?>" class="btn-logout"><i class="fas fa-cog"></i> Settings</a>
    </div>
  </header>

  <main class="main-content">
    <?php if(session('success')): ?>
    <div class="alert-st success"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
    <div class="alert-st error"><i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
  </main>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
function confirmDelete(formId) {
  if (confirm('Are you sure? This action cannot be undone.')) {
    document.getElementById(formId).submit();
  }
}
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>