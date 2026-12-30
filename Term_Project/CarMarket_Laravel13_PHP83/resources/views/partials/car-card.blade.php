<article class="car-card">
 <a class="car-photo" href="{{ route('cars.show',$car) }}">
  <img src="{{ $car->cover_url }}" alt="{{ $car->title }}" loading="lazy">
  <span class="car-type {{ $car->listing_type==='rent'?'rent':'' }}">{{ $car->listing_type==='rent'?'للإيجار':'للبيع' }}</span>
 </a>
 <div class="car-details"><div class="car-meta"><span>⌖ {{ $car->city }}</span><span> {{ $car->year }} </span></div>
 <h3><a href="{{ route('cars.show',$car) }}">{{ $car->title }}</a></h3>
 <div class="tags"><span>{{ $car->condition==='new'?'جديدة':'مستعملة' }}</span><span>{{ $car->transmission==='automatic'?'أوتوماتيك':'عادي' }}</span><span>{{ number_format($car->mileage) }} كم</span></div>
 <div class="car-bottom"><div><span class="small-muted">{{ $car->listing_type==='rent'?'السعر اليومي':'السعر المطلوب' }}</span><div class="price">{{ number_format((float)$car->price,0) }} <small>{{ $car->currency }}{{ $car->listing_type==='rent'?' / يوم':'' }}</small></div></div><a class="round-link" aria-label="تفاصيل السيارة" href="{{ route('cars.show',$car) }}">↖</a></div>
 </div>
</article>
