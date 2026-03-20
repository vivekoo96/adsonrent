<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title ?? 'Adsonrent'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
      * { box-sizing: border-box; margin: 0; padding: 0; }
      body { font-family: 'Inter', sans-serif; background: #f3f4f6; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2rem 1rem; }
      .logo { font-size: 1.5rem; font-weight: 800; background: linear-gradient(135deg, #2563eb, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 1.5rem; text-decoration: none; }
      .card { background: white; border-radius: 20px; padding: 2.5rem; width: 100%; max-width: 420px; box-shadow: 0 8px 24px rgba(0,0,0,.1); }
      .form-group { margin-bottom: 1.25rem; }
      label { display: block; font-size: .875rem; font-weight: 600; color: #374151; margin-bottom: .375rem; }
      input[type=text], input[type=email], input[type=password] {
        width: 100%; padding: .75rem 1rem; border: 1.5px solid #e5e7eb; border-radius: 10px;
        font-size: .9375rem; font-family: inherit; outline: none; transition: border-color .2s;
      }
      input:focus { border-color: #2563eb; }
      .btn-primary { width: 100%; padding: .875rem; background: linear-gradient(135deg,#2563eb,#7c3aed); color: white; border: none; border-radius: 12px; font-weight: 700; font-size: 1rem; cursor: pointer; font-family: inherit; transition: all .2s; }
      .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,.4); }
      .error-msg { color: #ef4444; font-size: .8125rem; margin-top: .25rem; }
      .alert-error { background: #fee2e2; color: #991b1b; padding: .75rem 1rem; border-radius: 10px; margin-bottom: 1rem; font-size: .875rem; }
      .alert-success { background: #dcfce7; color: #166534; padding: .75rem 1rem; border-radius: 10px; margin-bottom: 1rem; font-size: .875rem; }
      a { color: #2563eb; text-decoration: none; }
      a:hover { text-decoration: underline; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <a href="<?php echo e(route('home')); ?>" class="logo">Adsonrent</a>
    <div class="card">
        <?php echo e($slot); ?>

    </div>
</body>
</html>
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/components/layouts/guest.blade.php ENDPATH**/ ?>