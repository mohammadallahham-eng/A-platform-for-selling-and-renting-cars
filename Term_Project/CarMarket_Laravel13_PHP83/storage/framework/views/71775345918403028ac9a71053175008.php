<article class="car-card">
 <a class="car-photo" href="<?php echo e(route('cars.show',$car)); ?>">
  <img src="<?php echo e($car->cover_url); ?>" alt="<?php echo e($car->title); ?>" loading="lazy">
  <span class="car-type <?php echo e($car->listing_type==='rent'?'rent':''); ?>"><?php echo e($car->listing_type==='rent'?'للإيجار':'للبيع'); ?></span>
 </a>
 <div class="car-details"><div class="car-meta"><span>⌖ <?php echo e($car->city); ?></span><span> <?php echo e($car->year); ?> </span></div>
 <h3><a href="<?php echo e(route('cars.show',$car)); ?>"><?php echo e($car->title); ?></a></h3>
 <div class="tags"><span><?php echo e($car->condition==='new'?'جديدة':'مستعملة'); ?></span><span><?php echo e($car->transmission==='automatic'?'أوتوماتيك':'عادي'); ?></span><span><?php echo e(number_format($car->mileage)); ?> كم</span></div>
 <div class="car-bottom"><div><span class="small-muted"><?php echo e($car->listing_type==='rent'?'السعر اليومي':'السعر المطلوب'); ?></span><div class="price"><?php echo e(number_format((float)$car->price,0)); ?> <small><?php echo e($car->currency); ?><?php echo e($car->listing_type==='rent'?' / يوم':''); ?></small></div></div><a class="round-link" aria-label="تفاصيل السيارة" href="<?php echo e(route('cars.show',$car)); ?>">↖</a></div>
 </div>
</article>
<?php /**PATH C:\Users\lhaam\OneDrive\Desktop\Car_Platform_Project\CarMarket_Laravel13_PHP83\resources\views/partials/car-card.blade.php ENDPATH**/ ?>