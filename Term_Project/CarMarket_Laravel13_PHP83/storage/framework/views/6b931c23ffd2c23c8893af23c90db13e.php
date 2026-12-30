<?php $__env->startSection('title', 'الإشعارات'); ?>
<?php $__env->startSection('content'); ?>
    <div class="container page-pad">
        <div class="page-head">
            <div>
                <h1>الإشعارات والتنبيهات</h1>
                <p>تحديثات حالة إعلاناتك وحجوزاتك وطلباتك.</p>
            </div>
        </div>

        <?php if($notifications->count()): ?>
            <div class="notifications-list" style="display: flex; flex-direction: column; gap: 1rem;">
                <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="card"
                        style="padding: 1.25rem; border-right: 4px solid <?php echo e(is_null($notification->read_at) ? '#2563eb' : '#cbd5e1'); ?>;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
                            <div>
                                <h3 style="margin: 0 0 0.5rem 0; font-size: 1.1rem;">
                                    <?php echo e($notification->data['title'] ?? 'إشعار جديد'); ?>

                                </h3>
                                <p style="margin: 0 0 0.75rem 0; color: #475569;">
                                    <?php echo e($notification->data['body'] ?? ''); ?>

                                </p>
                                <small style="color: #94a3b8;">
                                    <?php echo e($notification->created_at->diffForHumans()); ?>

                                </small>
                            </div>

                            <div style="display: flex; gap: 0.5rem; align-items: center;">
                                <?php if(!empty($notification->data['url'])): ?>
                                    <a href="<?php echo e($notification->data['url']); ?>" class="btn primary">
                                        عرض التفاصيل
                                    </a>
                                <?php endif; ?>

                                <?php if(is_null($notification->read_at)): ?>
                                    <form method="POST"
                                        action="<?php echo e(route('account.notifications.read', $notification->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn secondary">
                                            تعليم كمقروء
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="pagination-wrap" style="margin-top: 1.5rem;">
                <?php echo e($notifications->links('pagination::tailwind')); ?>

            </div>
        <?php else: ?>
            <div class="empty-state">
                <h2>لا توجد إشعارات حالياً</h2>
                <a href="<?php echo e(url('/account')); ?>" class="btn primary">العودة لحسابي</a>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lhaam\OneDrive\Desktop\Car_Platform_Project\CarMarket_Laravel13_PHP83\resources\views/account/notifications.blade.php ENDPATH**/ ?>