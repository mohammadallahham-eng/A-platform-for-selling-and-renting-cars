<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo $__env->yieldContent('title','CarMarket'); ?> — CarMarket</title>
<meta name="description" content="منصة بيع وتأجير السيارات، عرض السيارات والحجز وطلبات الشراء في مكان واحد.">

<?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
 <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
<?php else: ?>
 <script defer src="<?php echo e(asset('js/site.js')); ?>"></script>
<?php endif; ?>
<link rel="stylesheet" href="<?php echo e(asset('css/site.css')); ?>">
</head>
<body>
<div class="announcement">سيارتك الجاية أقرب مما بتتخيل — بيع، اشتري أو استأجر بثقة</div>
<header class="site-header"><div class="container header-inner">
  <a class="brand" href="<?php echo e(route('home')); ?>"><span class="brand-mark">C<span>✦</span></span> <span>Car<span class="brand-accent">Market</span><small>CAR SALES & RENTALS</small></span></a>
  <button type="button" class="mobile-toggle" aria-label="القائمة" aria-controls="nav-main" data-mobile-toggle>☰</button>
  <nav class="nav-main" id="nav-main" data-mobile-menu>
    <a class="<?php echo e(request()->routeIs('home','cars.*')?'active':''); ?>" href="<?php echo e(route('cars.index')); ?>">استكشف السيارات</a>
    <?php if(auth()->guard()->check()): ?>
      <a href="<?php echo e(route('account.dashboard')); ?>">حسابي</a>
      <a href="<?php echo e(route('favorites.index')); ?>">المفضلة</a>
      <?php if(auth()->user()->isAdvertiser()): ?> <a href="<?php echo e(route('advertiser.cars.index')); ?>">لوحة المُعلن</a> <?php endif; ?>
      <?php if(auth()->user()->isAdmin()): ?> <a href="<?php echo e(route('admin.dashboard')); ?>">الإدارة</a> <?php endif; ?>
      <a href="<?php echo e(route('account.notifications')); ?>">التنبيهات <?php if(auth()->user()->unreadNotifications()->count()): ?> <span class="count-badge"><?php echo e(auth()->user()->unreadNotifications()->count()); ?></span> <?php endif; ?></a>
      <form action="<?php echo e(route('logout')); ?>" method="post"><?php echo csrf_field(); ?><button class="nav-logout" type="submit">خروج</button></form>
    <?php else: ?>
      <a href="<?php echo e(route('login')); ?>">تسجيل الدخول</a><a class="nav-register" href="<?php echo e(route('register')); ?>">ابدأ الآن ←</a>
    <?php endif; ?>
  </nav>
</div></header>
<main>
<div class="container flashes">
 <?php if(session('success')): ?> <div role="status" class="alert success">✓ <?php echo e(session('success')); ?></div> <?php endif; ?>
 <?php if(session('status')): ?> <div role="status" class="alert success"><?php echo e(session('status')); ?></div> <?php endif; ?>
 <?php if($errors->any()): ?> <div role="alert" class="alert error"><strong>يرجى مراجعة البيانات:</strong><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div> <?php endif; ?>
</div>
<?php echo $__env->yieldContent('content'); ?>
</main>
<footer class="footer"><div class="container footer-inner"><div><strong>CarMarket</strong><p>شكرا لزيارتكم</p></div><div><a href="<?php echo e(route('cars.index')); ?>">السيارات</a><span>•</span><a href="<?php echo e(route('register')); ?>">إنشاء حساب</a><span>•</span><span>© <?php echo e(date('Y')); ?></span></div></div></footer>
</body></html>
<?php /**PATH C:\Users\lhaam\OneDrive\Desktop\Car_Platform_Project\CarMarket_Laravel13_PHP83\resources\views/layouts/app.blade.php ENDPATH**/ ?>