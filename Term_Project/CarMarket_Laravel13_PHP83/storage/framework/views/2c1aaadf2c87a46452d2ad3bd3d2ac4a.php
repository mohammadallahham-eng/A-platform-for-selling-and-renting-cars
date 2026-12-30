<?php $__env->startSection('title', 'طلبات شراء العملاء'); ?>
<?php $__env->startSection('content'); ?>
    <div class="container page-pad">
        <div class="page-head">
            <div>
                <h1>طلبات شراء السيارات</h1>
                <p>قبول طلب الشراء يعني الموافقة على التواصل، وليس تحصيل المال أو نقل الملكية.</p>
            </div>
        </div>
        <div class="tabs"><a href="<?php echo e(route('advertiser.cars.index')); ?>">إعلاناتي</a><a
                href="<?php echo e(route('advertiser.bookings')); ?>">طلبات التأجير</a><a class="active"
                href="<?php echo e(route('advertiser.purchases')); ?>">طلبات الشراء</a></div>
        <div class="panel table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>السيارة</th>
                        <th>العميل</th>
                        <th>الرسالة</th>
                        <th>الحالة</th>
                        <th>الإجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($p->car->title); ?></td>
                            <td><?php echo e($p->customer->name); ?><small class="block muted"><?php echo e($p->customer->email); ?></small></td>
                            <td><?php echo e($p->message); ?></td>
                            <td><span
                                    class="status <?php echo e($p->status); ?>"><?php echo e(['pending' => 'معلّق', 'accepted' => 'مقبول', 'rejected' => 'مرفوض', 'cancelled' => 'ملغي'][$p->status]); ?></span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <?php if($p->status === 'pending'): ?>
                                        <form method="post" action="<?php echo e(route('advertiser.purchases.update', $p)); ?>"><?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?><input type="hidden" name="status" value="accepted"><button
                                                class="btn small primary">قبول</button></form>
                                        <form method="post" action="<?php echo e(route('advertiser.purchases.update', $p)); ?>"><?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?><input type="hidden" name="status" value="rejected"><button
                                                class="btn small danger">رفض</button></form>
                                    <?php endif; ?>
                                </div>
                            </td>
                    </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                            <td colspan="5" class="muted">لا توجد طلبات شراء حالياً.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="pagination-wrap"><?php echo e($requests->links('pagination::tailwind')); ?></div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lhaam\OneDrive\Desktop\Car_Platform_Project\CarMarket_Laravel13_PHP83\resources\views/advertiser/purchases.blade.php ENDPATH**/ ?>