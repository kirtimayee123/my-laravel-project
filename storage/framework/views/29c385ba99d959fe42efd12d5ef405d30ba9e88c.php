<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Slide Tackle</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--accent:#00e5ff;--accent2:#ff3d00;--black:#0a0a0a;--dark:#111111;--dark-card:#181818;--dark-border:#252525;--white:#f5f5f5;--muted:#888888;}
    *{box-sizing:border-box;margin:0;padding:0;}
    body{background:var(--black);font-family:'Barlow',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;}
    .bg-grid{position:fixed;inset:0;background-image:linear-gradient(rgba(0,229,255,0.03) 1px,transparent 1px),linear-gradient(90deg,rgba(0,229,255,0.03) 1px,transparent 1px);background-size:60px 60px;}
    .login-card{background:var(--dark-card);border:1px solid var(--dark-border);border-radius:8px;padding:48px 40px;width:100%;max-width:420px;position:relative;z-index:1;}
    .login-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--accent),var(--accent2));border-radius:8px 8px 0 0;}
    .logo{font-family:'Bebas Neue',sans-serif;font-size:2rem;color:var(--white);letter-spacing:0.05em;text-align:center;margin-bottom:8px;}
    .logo span{color:var(--accent);}
    .subtitle{text-align:center;color:var(--muted);font-size:0.85rem;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:36px;}
    label{display:block;font-size:0.75rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:6px;}
    input{width:100%;background:#111;border:1px solid var(--dark-border);border-radius:6px;padding:12px 16px;color:var(--white);font-size:0.95rem;outline:none;transition:border-color 0.3s;margin-bottom:20px;}
    input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(0,229,255,0.1);}
    input::placeholder{color:#444;}
    .btn-login{width:100%;background:var(--accent);color:var(--black);border:2px solid var(--accent);border-radius:6px;padding:14px;font-family:'Barlow',sans-serif;font-size:0.95rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;cursor:pointer;transition:all 0.3s;}
    .btn-login:hover{background:transparent;color:var(--accent);}
    .alert{padding:12px 16px;border-radius:6px;margin-bottom:20px;font-size:0.9rem;}
    .alert-danger{background:rgba(255,61,0,0.1);border:1px solid rgba(255,61,0,0.3);color:var(--accent2);}
    .alert-success{background:rgba(0,229,255,0.1);border:1px solid rgba(0,229,255,0.3);color:var(--accent);}
    .hint{text-align:center;color:var(--muted);font-size:0.78rem;margin-top:20px;padding-top:20px;border-top:1px solid var(--dark-border);}
    .hint strong{color:var(--accent);}
  </style>
</head>
<body>
<div class="bg-grid"></div>
<div class="login-card">
  <div class="logo">SLIDE<span>TACKLE</span></div>
  <div class="subtitle">Admin Panel</div>

  <?php if(session('error')): ?>
  <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?></div>
  <?php endif; ?>
  <?php if(session('success')): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?></div>
  <?php endif; ?>

  <form action="<?php echo e(route('admin.login.post')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <div>
      <label>Email Address</label>
      <input type="email" name="email" placeholder="admin@slidetackle.com" value="<?php echo e(old('email')); ?>" required autofocus>
      <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div style="color:var(--accent2);font-size:0.8rem;margin-top:-14px;margin-bottom:14px"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
      <label>Password</label>
      <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt me-2"></i>Login to Admin Panel</button>
  </form>

 <div class="mt-3 text-center">
    <a href="<?php echo e(route('home')); ?>" style="color:var(--accent)">
        <i class="fas fa-arrow-left"></i> Back to Home
    </a>
</div>

</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\slide-tackle-laravel\resources\views/admin/login.blade.php ENDPATH**/ ?>