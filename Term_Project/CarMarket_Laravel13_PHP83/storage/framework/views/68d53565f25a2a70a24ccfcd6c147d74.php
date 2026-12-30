<?php $__env->startSection('title','المفضلة'); ?>
<?php $__env->startSection('content'); ?>
<div class="container page-pad">
    <div class="page-head">
        <div>
            <h1>سياراتي المفضلة</h1>
            <p>إعلانات حفظتها للرجوع إلها لاحقاً.</p>
        </div>
    </div>
    
    <?php if($cars->count()): ?>
        <div class="car-grid">
            <?php $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('partials.car-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <div class="pagination-wrap">
            <?php echo e($cars->links('pagination::tailwind')); ?>

        </div>
    <?php else: ?>
        <div class="empty-state">
            <h2>المفضلة فاضية حالياً</h2>
            <a href="<?php echo e(route('cars.index')); ?>" class="btn primary">شوف السيارات المتاحة</a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lhaam\OneDrive\Desktop\Car_Platform_Project\CarMarket_Laravel13_PHP83\resources\views/favorites/index.blade.php ENDPATH**/ ?>