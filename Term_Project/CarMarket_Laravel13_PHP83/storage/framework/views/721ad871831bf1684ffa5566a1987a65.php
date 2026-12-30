<?php $__env->startSection('title','حسابي'); ?>
<?php $__env->startSection('content'); ?>
<div class="container page-pad">
    <div class="page-head">
        <div>
            <span class="eyebrow dark">لوحة حسابك</span>
            <h1>أهلاً، <?php echo e(auth()->user()->name); ?> 👋</h1>
            <p>كل نشاطاتك على المنصة بمكان واحد.</p>
        </div><a class="btn secondary" href="<?php echo e(route('account.profile')); ?>">إعدادات الحساب</a>
    </div>
    <div class="stat-grid"><div class="stat">
        <small>حجوزاتي</small>
        <strong><?php echo e($myBookings); ?></strong>
        <a href="<?php echo e(route('bookings.index')); ?>">استعرض ←</a>
    </div>
    <div class="stat">
        <small>طلبات الشراء</small>
        <strong><?php echo e($myRequests); ?></strong>
        <a href="<?php echo e(route('purchases.index')); ?>">استعرض ←</a>
    </div>
    <div class="stat"><small>المفضلة</small>
        <strong><?php echo e($favoritesCount); ?></strong>
        <a href="<?php echo e(route('favorites.index')); ?>">استعرض ←</a>
    </div><div class="stat"><small>إعلاناتي</small>
        <strong><?php echo e($myCars); ?></strong>
        <?php if(auth()->user()->isAdvertiser()): ?>
        <a href="<?php echo e(route('advertiser.cars.index')); ?>">استعرض ←</a>
        <?php endif; ?>
    </div>
</div>
<div class="dashboard-columns"><div class="panel">
    <h2>اختصارات سريعة</h2>
    <div class="quick-links">
        <a href="<?php echo e(route('cars.index')); ?>">🚘 تصفح السيارات <span>↖</span></a>
        <a href="<?php echo e(route('bookings.index')); ?>">📅 حجوزاتي <span>↖</span></a>
        <a href="<?php echo e(route('purchases.index')); ?>">✉ طلبات الشراء <span>↖</span></a>
        <?php if(auth()->user()->isAdvertiser()): ?>
        <a href="<?php echo e(route('advertiser.cars.create')); ?>">＋ نشر إعلان جديد <span>↖</span></a>
        <?php endif; ?> <?php if(auth()->user()->isAdmin()): ?><a href="<?php echo e(route('admin.dashboard')); ?>">⚙ لوحة الإدارة <span>↖</span>
        </a>
        <?php endif; ?>
    </div>
</div>
<div class="panel">
    <h2>آخر التنبيهات</h2>
    <?php $__empty_1 = true; $__currentLoopData = $recentNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="notification-mini">
        <strong><?php echo e($n->data['title']??'تنبيه'); ?></strong>
        <p><?php echo e($n->data['body']??''); ?></p>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="muted">ما في تنبيهات حالياً.</p>
    <?php endif; ?>
    <a href="<?php echo e(route('account.notifications')); ?>" class="text-link">عرض كل التنبيهات ←</a>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lhaam\OneDrive\Desktop\Car_Platform_Project\CarMarket_Laravel13_PHP83\resources\views/account/dashboard.blade.php ENDPATH**/ ?>