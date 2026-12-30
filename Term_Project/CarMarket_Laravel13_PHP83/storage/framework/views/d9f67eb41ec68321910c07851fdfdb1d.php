<?php $__env->startSection('title', 'استكشف السيارات'); ?>
<?php $__env->startSection('content'); ?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy"><span class="eyebrow">✦ رحلتك بتبدأ هون</span>
            <h1>دوّر على سيارتك<br><em>وانت مرتاح.</em></h1>
            <p>تصفّح سيارات للبيع أو الإيجار، قارن الأسعار والمواصفات، وقدّم طلبك بخطوات بسيطة وواضحة.</p>
            <div class="hero-actions"><a href="#browse" class="btn primary">استكشف العروض ↙</a><a href="<?php echo e(route('register')); ?>" class="btn ghost-light">انشر سيارتك</a></div>
            <div class="hero-stats"><span><strong><?php echo e(\App\Models\Car::where('status', 'approved')->count()); ?>+</strong> إعلان متاح</span><span><strong>2</strong> بيع وإيجار</span><span><strong>100%</strong> تصفح مجاني</span></div>
        </div>
        <div class="hero-visual">
            <div class="glass-card"><span class="glass-icon">✦</span><strong>اختيار أذكى، خطوة أسهل</strong>
                <p>من البحث للحجز، كل شي بمكان واحد.</p>
            </div><img src="<?php echo e(asset('images/hero-car.svg')); ?>" alt="رسم سيارة أنيق">
        </div>
    </div>
</section>
<section class="container discover" id="browse">
    <div class="section-head">
        <div><span class="eyebrow dark">سيارات تناسب خططك</span>
            <h2>اختَر رحلتك القادمة</h2>
            <p>فلتر النتائج حسب الماركة، السعر، سنة الصنع أو المدينة.</p>
        </div>
        <div class="view-count"><?php echo e($cars->total()); ?> إعلان مطابق</div>
    </div>
    <form class="filter-panel" action="<?php echo e(route('cars.index')); ?>" method="get">
        <div class="filter-grid">
            <label><span>ابحث عن سيارة</span><input type="search" name="q" value="<?php echo e($filters['q'] ?? ''); ?>" placeholder="تويوتا، كامري، مرسيدس..."></label>
            <label><span>نوع العرض</span><select name="listing_type">
                    <option value="">الكل</option>
                    <option value="sale" <?php if (($filters['listing_type'] ?? '') === 'sale'): echo 'selected';
                                            endif; ?>>للبيع</option>
                    <option value="rent" <?php if (($filters['listing_type'] ?? '') === 'rent'): echo 'selected';
                                            endif; ?>>للإيجار</option>
                </select></label>
            <label><span>الماركة</span><input name="brand" value="<?php echo e($filters['brand'] ?? ''); ?>" placeholder="Toyota"></label>
            <label><span>المدينة</span><input name="city" value="<?php echo e($filters['city'] ?? ''); ?>" placeholder="دمشق"></label>
            <label><span>الحالة</span><select name="condition">
                    <option value="">الكل</option>
                    <option value="new" <?php if (($filters['condition'] ?? '') === 'حشلهnew'): echo 'selected';
                                        endif; ?>>جديدة</option>
                    <option value="used" <?php if (($filters['condition'] ?? '') === 'used'): echo 'selected';
                                            endif; ?>>مستعملة</option>
                </select></label>
            <label><span>أقل سعر (ل.س)</span><input name="min_price" type="number" step="0.001" min="0" value="<?php echo e($filters['min_price'] ?? ''); ?>" placeholder="0"></label>
            <label><span>أعلى سعر (ل.س)</span><input name="max_price" type="number" step="0.001" min="0" value="<?php echo e($filters['max_price'] ?? ''); ?>" placeholder="بدون حد"></label>
            <label><span>سنة من</span><input name="min_year" type="number" min="1980" max="2100" value="<?php echo e($filters['min_year'] ?? ''); ?>" placeholder="2018"></label>
            <label><span>سنة حتى</span><input name="max_year" type="number" min="1980" max="2100" value="<?php echo e($filters['max_year'] ?? ''); ?>" placeholder="2026"></label>
            <label><span>الترتيب</span><select name="sort">
                    <option value="newest">الأحدث</option>
                    <option value="price_asc" <?php if (($filters['sort'] ?? '') === 'price_asc'): echo 'selected';
                                                endif; ?>>السعر: الأقل</option>
                    <option value="price_desc" <?php if (($filters['sort'] ?? '') === 'price_desc'): echo 'selected';
                                                endif; ?>>السعر: الأعلى</option>
                    <option value="year_desc" <?php if (($filters['sort'] ?? '') === 'year_desc'): echo 'selected';
                                                endif; ?>>سنة الصنع: الأحدث</option>
                </select></label>
        </div>
        <div class="filter-actions"><button class="btn primary" type="submit">عرض النتائج ↖</button><a href="<?php echo e(route('cars.index')); ?>" class="btn secondary">إعادة ضبط</a></div>
    </form>
    <?php if ($cars->count()): ?> <div class="car-grid"><?php $__currentLoopData = $cars;
                                                        $__env->addLoop($__currentLoopData);
                                                        foreach ($__currentLoopData as $car): $__env->incrementLoopIndices();
                                                            $loop = $__env->getLastLoop(); ?> <?php echo $__env->make('partials.car-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach;
                                                                                                                                                                                                                            $__env->popLoop();
                                                                                                                                                                                                                            $loop = $__env->getLastLoop(); ?></div>
        <div class="pagination-wrap"><?php echo e($cars->links()); ?></div>
    <?php else: ?> <div class="empty-state"><span>⌕</span>
            <h3>ما لقينا سيارات بتطابق طلبك</h3>
            <p>جرّب تغيير الفلاتر أو إزالة بعض الشروط.</p><a href="<?php echo e(route('cars.index')); ?>" class="btn primary">عرض كل السيارات</a>
        </div> <?php endif; ?>
</section>
<section class="wide-cta">
    <div class="container cta-inner">
        <div><span class="eyebrow">عندك سيارة بدك تعرضها؟</span>
            <h2>الإعلان عن سيارتك أسهل مما بتتخيّل</h2>
            <p>سجّل كمُعلن، أضف الصور والتفاصيل، وخلي الإدارة تراجع الإعلان قبل نشره.</p>
        </div><a class="btn white" href="<?php echo e(route('register')); ?>">أنشئ حساب مُعلن ←</a>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lhaam\OneDrive\Desktop\منصة سيارت نظيف\CarMarket_Laravel13_PHP83\resources\views/cars/index.blade.php ENDPATH**/ ?>