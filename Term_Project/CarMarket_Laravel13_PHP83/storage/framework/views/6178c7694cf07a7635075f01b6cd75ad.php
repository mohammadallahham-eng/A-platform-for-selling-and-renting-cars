<?php $__env->startSection('title','إعلاناتي'); ?>
<?php $__env->startSection('content'); ?>
<div class="container page-pad">
    <div class="page-head">
        <div><span class="eyebrow dark">لوحة المُعلن</span><h1>إدارة إعلاناتك</h1>
            <p>تابع حالة الإعلانات، واحجز المواعيد، وردّ على طلبات العملاء.</p></div>
        <a class="btn primary" href="<?php echo e(route('advertiser.cars.create')); ?>">＋ إعلان جديد</a></div>
<div class="tabs"><a class="active" href="<?php echo e(route('advertiser.cars.index')); ?>">إعلاناتي</a>
    <a href="<?php echo e(route('advertiser.bookings')); ?>">طلبات التأجير</a>
    <a href="<?php echo e(route('advertiser.purchases')); ?>">طلبات الشراء</a></div>
<div class="panel table-scroll">
    <table class="data-table"><thead><tr><th>الإعلان</th><th>نوعه</th><th>السعر</th><th>الحالة</th><th>التحكم</th></tr></thead>
        <tbody><?php $__empty_1 = true; $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td><a href="<?php echo e(route('cars.show',$car)); ?>"><?php echo e($car->title); ?></a>
            <small class="block muted"><?php echo e($car->brand); ?> / <?php echo e($car->year); ?></small><?php if($car->moderation_note): ?><small class="block muted">ملاحظة الإدارة: <?php echo e($car->moderation_note); ?></small>
            <?php endif; ?></td><td><?php echo e($car->listing_type==='rent'?'تأجير':'بيع'); ?></td>
            <td><?php echo e(number_format((float)$car->price, 0)); ?> ل.س</td>
            <td><span class="status <?php echo e($car->status); ?>"><?php echo e(['pending'=>'قيد المراجعة','approved'=>'منشور','rejected'=>'مرفوض','archived'=>'مؤرشف','sold'=>'مباع'][$car->status]); ?></span>
            </td><td><div class="row-actions"><a href="<?php echo e(route('advertiser.cars.edit',$car)); ?>" class="btn small secondary">تعديل</a>
                <?php if(in_array($car->status,['pending','approved','rejected'])): ?><form method="post" action="<?php echo e(route('advertiser.cars.archive',$car)); ?>" data-confirm="أرشفة الإعلان؟"><?php echo csrf_field(); ?> 
                    <?php echo method_field('PATCH'); ?><button class="btn small danger">أرشفة</button></form><?php endif; ?> 
                    <?php if(in_array($car->status,['archived','rejected'])): ?><form method="post" action="<?php echo e(route('advertiser.cars.reactivate',$car)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn small">إعادة تقديم</button></form><?php endif; ?>
                     <?php if($car->status==='approved' && $car->listing_type==='sale'): ?><form method="post" action="<?php echo e(route('advertiser.cars.sold',$car)); ?>" data-confirm="هل تم بيع السيارة فعلاً؟"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn small">تم البيع</button></form><?php endif; ?></div></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                     <tr><td colspan="5" class="muted">ما عندك إعلانات بعد. ابدأ بإعلانك الأول!</td></tr><?php endif; ?></tbody></table>
                     <div class="pagination-wrap"><?php echo e($cars->links('pagination::tailwind')); ?></div></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lhaam\OneDrive\Desktop\Car_Platform_Project\CarMarket_Laravel13_PHP83\resources\views/advertiser/index.blade.php ENDPATH**/ ?>