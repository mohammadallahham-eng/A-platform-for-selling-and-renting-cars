@extends('layouts.app')
@section('title', 'استكشف السيارات')
@section('content')
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy"><span class="eyebrow">✦ رحلتك بتبدأ هون</span>
                <h1>دوّر على سيارتك<br><em>وانت مرتاح.</em></h1>
                <p>تصفّح سيارات للبيع أو الإيجار، قارن الأسعار والمواصفات، وقدّم طلبك بخطوات بسيطة وواضحة.</p>
                <div class="hero-actions"><a href="#browse" class="btn primary">استكشف العروض ↙</a><a
                        href="{{ route('register') }}" class="btn ghost-light">انشر سيارتك</a></div>
                <div class="hero-stats"><span><strong>{{ \App\Models\Car::where('status', 'approved')->count() }}+</strong>
                        إعلان متاح</span><span><strong>2</strong> بيع وإيجار</span><span><strong>100%</strong> تصفح
                        مجاني</span></div>
            </div>
            <div class="hero-visual">
                <div class="glass-card"><span class="glass-icon">✦</span><strong>اختيار أذكى، خطوة أسهل</strong>
                    <p>من البحث للحجز، كل شي بمكان واحد.</p>
                </div><img src="{{ asset('images/hero-car.svg') }}" alt="رسم سيارة أنيق">
            </div>
        </div>
    </section>
    <section class="container discover" id="browse">
        <div class="section-head">
            <div><span class="eyebrow dark">سيارات تناسب خططك</span>
                <h2>اختَر رحلتك القادمة</h2>
                <p>فلتر النتائج حسب الماركة، السعر، سنة الصنع أو المدينة.</p>
            </div>
            <div class="view-count">{{ $cars->total() }} إعلان مطابق</div>
        </div>
        <form class="filter-panel" action="{{ route('cars.index') }}" method="get">
            <div class="filter-grid">
                <label><span>ابحث عن سيارة</span><input type="search" name="q" value="{{ $filters['q'] ?? '' }}"
                        placeholder="تويوتا، كامري، مرسيدس..."></label>
                <label><span>نوع العرض</span><select name="listing_type">
                        <option value="">الكل</option>
                        <option value="sale" @selected(($filters['listing_type'] ?? '') === 'sale')>للبيع</option>
                        <option value="rent" @selected(($filters['listing_type'] ?? '') === 'rent')>للإيجار</option>
                    </select></label>
                <label><span>الماركة</span><input name="brand" value="{{ $filters['brand'] ?? '' }}"
                        placeholder="Toyota"></label>
                <label><span>المدينة</span><input name="city" value="{{ $filters['city'] ?? '' }}"
                        placeholder="دمشق"></label>
                <label><span>الحالة</span><select name="condition">
                        <option value="">الكل</option>
                        <option value="new" @selected(($filters['condition'] ?? '') === 'حشلهnew')>جديدة</option>
                        <option value="used" @selected(($filters['condition'] ?? '') === 'used')>مستعملة</option>
                    </select></label>
                <label><span>أقل سعر (ل.س)</span><input name="min_price" type="number" step="0.001" min="0"
                        value="{{ $filters['min_price'] ?? '' }}" placeholder="0"></label>
                <label><span>أعلى سعر (ل.س)</span><input name="max_price" type="number" step="0.001" min="0"
                        value="{{ $filters['max_price'] ?? '' }}" placeholder="بدون حد"></label>
                <label><span>سنة من</span><input name="min_year" type="number" min="1980" max="2100"
                        value="{{ $filters['min_year'] ?? '' }}" placeholder="2018"></label>
                <label><span>سنة حتى</span><input name="max_year" type="number" min="1980" max="2100"
                        value="{{ $filters['max_year'] ?? '' }}" placeholder="2026"></label>
                <label><span>الترتيب</span><select name="sort">
                        <option value="newest">الأحدث</option>
                        <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>السعر: الأقل</option>
                        <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>السعر: الأعلى</option>
                        <option value="year_desc" @selected(($filters['sort'] ?? '') === 'year_desc')>سنة الصنع: الأحدث</option>
                    </select></label>
            </div>
            <div class="filter-actions"><button class="btn primary" type="submit">عرض النتائج ↖</button><a
                    href="{{ route('cars.index') }}" class="btn secondary">إعادة ضبط</a></div>
        </form>
        @if ($cars->count())
            <div class="car-grid">
                @foreach ($cars as $car)
                    @include('partials.car-card')
                @endforeach
            </div>
            <div class="pagination-wrap">{{ $cars->links() }}</div>
        @else
            <div class="empty-state"><span>⌕</span>
                <h3>ما لقينا سيارات بتطابق طلبك</h3>
                <p>جرّب تغيير الفلاتر أو إزالة بعض الشروط.</p><a href="{{ route('cars.index') }}" class="btn primary">عرض
                    كل السيارات</a>
            </div>
        @endif
    </section>
    <section class="wide-cta">
        <div class="container cta-inner">
            <div><span class="eyebrow">عندك سيارة بدك تعرضها؟</span>
                <h2>الإعلان عن سيارتك أسهل مما بتتخيّل</h2>
                <p>سجّل كمُعلن، أضف الصور والتفاصيل، وخلي الإدارة تراجع الإعلان قبل نشره.</p>
            </div><a class="btn white" href="{{ route('register') }}">أنشئ حساب مُعلن ←</a>
        </div>
    </section>
@endsection
