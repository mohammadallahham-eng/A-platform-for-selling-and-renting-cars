<?php $__env->startSection('title', 'حجوزات العملاء'); ?>
<?php $__env->startSection('content'); ?>
    <div class="container page-pad">
        <div class="page-head">
            <div>
                <h1>طلبات تأجير السيارات</h1>
                <p>تأكيد الحجوزات يتم بعد التحقق من عدم تداخل التواريخ مع أي حجز مؤكد.</p>
            </div>
        </div>
        <div class="tabs"><a href="<?php echo e(route('advertiser.cars.index')); ?>">إعلاناتي</a><a class="active"
                href="<?php echo e(route('advertiser.bookings')); ?>">طلبات التأجير</a><a href="<?php echo e(route('advertiser.purchases')); ?>">طلبات
                الشراء</a></div>
        <div class="panel table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>السيارة / العميل</th>
                        <th>الفترة</th>
                        <th>التكلفة</th>
                        <th>الحالة</th>
                        <th>الإجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($b->car->title); ?></strong><small class="block muted"><?php echo e($b->customer->name); ?> —
                                    <?php echo e($b->customer->email); ?></small>
                                <?php if($b->note): ?>
                                    <small class="block"><?php echo e($b->note); ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($b->start_date->format('Y-m-d')); ?> إلى <?php echo e($b->end_date->format('Y-m-d')); ?></td>
                            <td><?php echo e(number_format((float) $b->total_price, 3)); ?> ل.س</td>
                            <td><span
                                    class="status <?php echo e($b->status); ?>"><?php echo e(['pending' => 'معلّق', 'confirmed' => 'مؤكد', 'rejected' => 'مرفوض', 'cancelled' => 'ملغي', 'completed' => 'مكتمل'][$b->status]); ?></span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <?php if($b->status === 'pending'): ?>
                                        <form method="post" action="<?php echo e(route('advertiser.bookings.update', $b)); ?>"><?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?><input type="hidden" name="status" value="confirmed"><button
                                                class="btn small primary">تأكيد</button></form>
                                        <form method="post" action="<?php echo e(route('advertiser.bookings.update', $b)); ?>"><?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?><input type="hidden" name="status" value="rejected"><button
                                                class="btn small danger">رفض</button></form>
                                    <?php elseif($b->status === 'confirmed'): ?>
                                        <form method="post" action="<?php echo e(route('advertiser.bookings.update', $b)); ?>"><?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?><input type="hidden" name="status" value="completed"><button
                                                class="btn small">إنهاء بعد تاريخ الحجز</button></form>
                                    <?php endif; ?>
                                </div>
                            </td>
                    </tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr>
                            <td colspan="5" class="muted">ما في حجوزات لسياراتك.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="pagination-wrap"><?php echo e($bookings->links('pagination::tailwind')); ?></div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lhaam\OneDrive\Desktop\Car_Platform_Project\CarMarket_Laravel13_PHP83\resources\views/advertiser/bookings.blade.php ENDPATH**/ ?>