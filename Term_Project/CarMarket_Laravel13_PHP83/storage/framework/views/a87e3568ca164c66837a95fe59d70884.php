<?php $__env->startSection('title', $car->title ?? 'تفاصيل السيارة'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container page-pad" style="max-width: 1100px; margin: 0 auto; padding: 30px 15px;">

        <!-- رسالة النجاح عند إرسال الطلب -->
        <?php if(session('success')): ?>
            <div
                style="background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
                ✅ <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <!-- رأس الصفحة -->
        <div class="page-head"
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 1px solid #eaeaea; padding-bottom: 15px;">
            <div>
                <span class="eyebrow dark"
                    style="background: #e2e8f0; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; color: #475569;">تفاصيل
                    العرض</span>
                <h1 style="margin: 8px 0 5px 0; font-size: 26px; color: #1e293b;"><?php echo e($car->title); ?></h1>
                <p style="color: #64748b; margin: 0; font-size: 15px;"><?php echo e($car->brand); ?> • <?php echo e($car->model); ?> •
                    (<?php echo e($car->year); ?>)</p>
            </div>
            <div>
                <a href="<?php echo e(route('cars.index')); ?>" class="btn secondary"
                    style="background: #f1f5f9; color: #334155; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 500; font-size: 14px;">←
                    العودة للقائمة</a>
            </div>
            <!-- بطاقة اسم الناشر / المعلن -->
            <div class="panel"
                style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 15px 20px; display: flex; align-items: center; gap: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                <div
                    style="width: 40px; height: 40px; background: #0f172a; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 16px;">
                    <?php echo e(mb_substr($car->owner?->name ?? 'م', 0, 1)); ?>

                </div>
                <div>
                    <span style="display: block; font-size: 11px; color: #64748b;">المعلن / الناشر</span>
                    <strong style="color: #1e293b; font-size: 15px;"><?php echo e($car->owner?->name ?? 'غير معروف'); ?></strong>
                </div>
            </div>
        </div>

        <!-- شبكة المحتوى الرئيسية -->
        <div style="display: grid; grid-template-columns: 1fr 1.3fr; gap: 30px; align-items: start;">

            <!-- العمود الأيمن: الصورة والسعر وزر الطلب والمفضلة -->
            <div style="display: flex; flex-direction: column; gap: 20px;">

                <div class="panel"
                    style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); text-align: center;">
                    <?php if($car->images->count() > 0): ?>
                        <img src="<?php echo e(asset('storage/' . $car->images->first()->path)); ?>" alt="<?php echo e($car->title); ?>"
                            style="width: 100%; border-radius: 8px; object-fit: cover; max-height: 380px;">
                    <?php else: ?>
                        <div style="padding: 60px; background: #f8fafc; border-radius: 8px; color: #94a3b8;">لا توجد صورة
                            متاحة</div>
                    <?php endif; ?>
                </div>

                <!-- بطاقة السعر والطلب والمفضلة -->
                <div class="panel"
                    style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; gap: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">

                    <div
                        style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                        <div>
                            <span style="display: block; font-size: 13px; color: #64748b;">السعر المطلوب</span>
                            <span
                                style="font-size: 22px; font-weight: bold; color: #0284c7;"><?php echo e(number_format($car->price ?? 0)); ?>

                                ل.س</span>
                        </div>

                        <!-- زر المفضلة التفاعلي -->
                        <?php if(auth()->guard()->check()): ?>
                            <form action="<?php echo e(route('favorites.toggle', $car->id)); ?>" method="POST" style="margin: 0;">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                    style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #334155; padding: 10px 14px; border-radius: 6px; cursor: pointer; font-size: 16px; transition: all 0.2s ease;"
                                    onmouseover="this.style.background='#e2e8f0'; this.style.transform='scale(1.05)';"
                                    onmouseout="this.style.background='#f1f5f9'; this.style.transform='scale(1)';"
                                    title="إضافة/إزالة من المفضلة">
                                    ❤️
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <!-- نموذج طلب الشراء أو الحجز مع خانة الرسالة -->
                    <div>
                        <?php if(auth()->guard()->check()): ?>
                            <?php if(auth()->id() !== $car->user_id): ?>
                                <?php if($car->listing_type === 'rent'): ?>
                                    <form action="<?php echo e(route('bookings.store', $car->id)); ?>" method="POST"
                                        style="display: flex; flex-direction: column; gap: 10px; margin: 0;">
                                        <?php echo csrf_field(); ?>
                                        <textarea name="message" placeholder="اكتب تفاصيل أو ملاحظات الحجز هنا..." required
                                            style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; resize: none; height: 65px; box-sizing: border-box;"></textarea>
                                        <button type="submit"
                                            style="width: 100%; background: #0284c7; color: #fff; padding: 12px; border-radius: 6px; border: none; cursor: pointer; font-weight: 500; font-size: 14px;">
                                            📅 إرسال طلب استئجار
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <form action="<?php echo e(route('purchases.store', $car->id)); ?>" method="POST"
                                        style="display: flex; flex-direction: column; gap: 10px; margin: 0;">
                                        <?php echo csrf_field(); ?>
                                        <textarea name="message" placeholder="اكتب رسالتك للبائع (مثلاً: أود معاينة السيارة)..." required
                                            style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; resize: none; height: 65px; box-sizing: border-box;"></textarea>
                                        <button type="submit"
                                            style="width: 100%; background: #0f172a; color: #fff; padding: 12px; border-radius: 6px; border: none; cursor: pointer; font-weight: 500; font-size: 14px;">
                                            🛒 إرسال طلب شراء
                                        </button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <div
                                    style="text-align: center; padding: 12px; background: #f1f5f9; color: #64748b; border-radius: 6px; font-weight: 500; font-size: 14px;">
                                    هذا إعلانك الخاص
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>"
                                style="display: block; text-align: center; background: #0f172a; color: #fff; padding: 12px; border-radius: 6px; text-decoration: none; font-weight: 500; font-size: 14px;">
                                سجّل الدخول للطلب
                            </a>
                        <?php endif; ?>
                    </div>

                </div>
            </div>

            <!-- العمود الأيسر: المواصفات والتفاصيل -->
            <div style="display: flex; flex-direction: column; gap: 20px;">

                <!-- بطاقة المواصفات -->
                <div class="panel"
                    style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                    <h3
                        style="margin-top: 0; margin-bottom: 20px; font-size: 18px; color: #1e293b; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px;">
                        مواصفات السيارة</h3>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;"><strong
                                style="color: #64748b; display: block; font-size: 12px;">الماركة</strong> <span
                                style="color: #334155; font-weight: 600;"><?php echo e($car->brand); ?></span></div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;"><strong
                                style="color: #64748b; display: block; font-size: 12px;">الطراز</strong> <span
                                style="color: #334155; font-weight: 600;"><?php echo e($car->model); ?></span></div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;"><strong
                                style="color: #64748b; display: block; font-size: 12px;">سنة الصنع</strong> <span
                                style="color: #334155; font-weight: 600;"><?php echo e($car->year); ?></span></div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;"><strong
                                style="color: #64748b; display: block; font-size: 12px;">المسافة المقطوعة</strong> <span
                                style="color: #334155; font-weight: 600;"><?php echo e($car->mileage ?? 'غير متوفر'); ?> كم</span>
                        </div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;"><strong
                                style="color: #64748b; display: block; font-size: 12px;">ناقل الحركة</strong> <span
                                style="color: #334155; font-weight: 600;"><?php echo e($car->transmission ?? 'غير محدد'); ?></span>
                        </div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;"><strong
                                style="color: #64748b; display: block; font-size: 12px;">نوع الوقود</strong> <span
                                style="color: #334155; font-weight: 600;"><?php echo e($car->fuel ?? 'غير محدد'); ?></span></div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;"><strong
                                style="color: #64748b; display: block; font-size: 12px;">الموقع</strong> <span
                                style="color: #334155; font-weight: 600;"><?php echo e($car->city ?? 'غير محدد'); ?></span></div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;"><strong
                                style="color: #64748b; display: block; font-size: 12px;">الحالة</strong> <span
                                style="color: #334155; font-weight: 600;"><?php echo e($car->condition ?? 'مستعملة'); ?></span></div>
                    </div>
                </div>

                <!-- بطاقة الوصف -->
                <div class="panel"
                    style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                    <h3 style="margin-top: 0; margin-bottom: 12px; font-size: 18px; color: #1e293b;">وصف السيارة</h3>
                    <p style="color: #475569; margin: 0; line-height: 1.7; font-size: 14px;">
                        <?php echo e($car->description ?? 'لا يوجد وصف مضاف لهذا الإعلان حالياً.'); ?></p>
                </div>

            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lhaam\OneDrive\Desktop\منصة سيارت نظيف\CarMarket_Laravel13_PHP83\resources\views/cars/show.blade.php ENDPATH**/ ?>