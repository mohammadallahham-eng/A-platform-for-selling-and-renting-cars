<?php $__env->startSection('title','طلبات الشراء'); ?>
<?php $__env->startSection('content'); ?>
<div class="container page-pad">
    <div class="page-head">
        <div>
            <h1>طلبات الشراء</h1>
            <p>هاي الطلبات للتواصل المبدئي، ما فيها دفع إلكتروني.</p>
        </div>
        <a class="btn secondary" href="<?php echo e(route('cars.index',['listing_type'=>'sale'])); ?>">سيارات للبيع</a>
    </div>

    <div class="panel table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>السيارة</th>
                    <th>الرسالة</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><a href="<?php echo e(route('cars.show',$p->car)); ?>"><?php echo e($p->car->title); ?></a></td>
                    <td><?php echo e(\Illuminate\Support\Str::limit($p->message,85)); ?></td>
                    <td>
                        <span class="status <?php echo e($p->status); ?>">
                            <?php echo e(['pending'=>'معلق','accepted'=>'مقبول','rejected'=>'مرفوض','cancelled'=>'ملغي'][$p->status]); ?>

                        </span>
                    </td>
                    <td><?php echo e($p->created_at->format('Y-m-d')); ?></td>
                    <td>
                        <?php if($p->status === 'pending'): ?>
                            <!-- هنا يمكنك وضع زر إلغاء الطلب أو الفورم الخاص به بشكل صحيح -->
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" style="text-align: center;">لا توجد طلبات شراء حالياً.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- أزرار التنقل بين الصفحات (Pagination) في المكان الصحيح خارج الجدول -->
    <div style="margin-top: 20px;">
        <?php echo e($requests->links('pagination::tailwind')); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lhaam\OneDrive\Desktop\Car_Platform_Project\CarMarket_Laravel13_PHP83\resources\views/purchases/index.blade.php ENDPATH**/ ?>