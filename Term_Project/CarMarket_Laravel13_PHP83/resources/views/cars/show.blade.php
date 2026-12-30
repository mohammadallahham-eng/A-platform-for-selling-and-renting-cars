@extends('layouts.app')
@section('title', $car->title ?? 'تفاصيل السيارة')

@section('content')
    @php
        $carImages = $car->images ?? collect();
        $firstImage = $carImages->first();
        $isRent = ($car->listing_type ?? 'sale') === 'rent';
    @endphp

    <div class="container page-pad" style="max-width: 1100px; margin: 0 auto; padding: 30px 15px;">



        <div class="page-head"
            style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 25px; border-bottom: 1px solid #eaeaea; padding-bottom: 15px;">
            <div>
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <span class="eyebrow dark"
                        style="background: #e2e8f0; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; color: #475569;">
                        تفاصيل العرض
                    </span>
                    <span
                        style="background: {{ $isRent ? '#e0f2fe' : '#dcfce7' }}; color: {{ $isRent ? '#0369a1' : '#166534' }}; border: 1px solid {{ $isRent ? '#bae6fd' : '#bbf7d0' }}; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700;">
                        {{ $isRent ? 'للإيجار' : 'للبيع' }}
                    </span>
                </div>
                <h1 style="margin: 8px 0 5px 0; font-size: 26px; color: #1e293b;">{{ $car->title }}</h1>
                <p style="color: #64748b; margin: 0; font-size: 15px;">
                    {{ $car->brand }} • {{ $car->model }} • ({{ $car->year }})
                </p>
            </div>

            <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                <a href="{{ route('cars.index') }}" class="btn secondary"
                    style="background: #f1f5f9; color: #334155; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 500; font-size: 14px;">
                    ← العودة للقائمة
                </a>

                <div class="panel"
                    style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 18px; display: flex; align-items: center; gap: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                    <div
                        style="width: 40px; height: 40px; background: #0f172a; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 16px;">
                        {{ mb_substr($car->owner?->name ?? 'م', 0, 1) }}
                    </div>
                    <div>
                        <span style="display: block; font-size: 11px; color: #64748b;">المعلن / الناشر</span>
                        <strong style="color: #1e293b; font-size: 15px;">{{ $car->owner?->name ?? 'غير معروف' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1.3fr; gap: 30px; align-items: start;">

            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div class="panel"
                    style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); text-align: center;">
                    @if ($firstImage)
                        <img id="mainCarImage" src="{{ asset('storage/' . ltrim($firstImage->path, '/')) }}"
                            alt="{{ $car->title }}"
                            style="width: 100%; border-radius: 8px; object-fit: cover; max-height: 380px;">

                        @if ($carImages->count() > 1)
                            <div
                                style="display: flex; gap: 8px; margin-top: 10px; overflow-x: auto; padding-bottom: 4px; justify-content: center;">
                                @foreach ($carImages as $index => $image)
                                    @php $imgUrl = asset('storage/' . ltrim($image->path, '/')); @endphp
                                    <button type="button" class="car-thumb-btn" data-src="{{ $imgUrl }}"
                                        onclick="switchCarImage(this)"
                                        style="border: 2px solid {{ $index === 0 ? '#0284c7' : '#e2e8f0' }}; border-radius: 8px; padding: 2px; background: #fff; cursor: pointer; flex: 0 0 auto;">
                                        <img src="{{ $imgUrl }}"
                                            alt="{{ $car->title }} - صورة {{ $index + 1 }}"
                                            style="width: 78px; height: 58px; object-fit: cover; border-radius: 6px; display: block;">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div style="padding: 60px; background: #f8fafc; border-radius: 8px; color: #94a3b8;">
                            لا توجد صورة متاحة
                        </div>
                    @endif
                </div>

                <div class="panel"
                    style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; gap: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                        <div>
                            <span style="display: block; font-size: 13px; color: #64748b;">
                                {{ $isRent ? 'بدل الإيجار' : 'السعر المطلوب' }}
                            </span>
                            <span style="font-size: 22px; font-weight: bold; color: #0284c7;">
                                {{ number_format($car->price ?? 0) }} ل.س
                            </span>
                        </div>

                        @auth
                            <form action="{{ route('favorites.toggle', $car->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit"
                                    style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #334155; padding: 10px 14px; border-radius: 6px; cursor: pointer; font-size: 16px;"
                                    title="إضافة/إزالة من المفضلة">
                                    ❤️
                                </button>
                            </form>
                        @endauth
                    </div>

                    <div>
                        @auth
                            @if (auth()->id() !== $car->user_id)
                                @if ($isRent)
                                    <form action="{{ route('bookings.store', $car->id) }}" method="POST"
                                        style="display: flex; flex-direction: column; gap: 10px; margin: 0;">
                                        @csrf

                                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                            <div>
                                                <label
                                                    style="display: block; font-size: 12px; color: #475569; margin-bottom: 4px;">
                                                    تاريخ البداية
                                                </label>
                                                <input type="date" name="start_date" value="{{ old('start_date') }}"
                                                    min="{{ now()->toDateString() }}" required
                                                    style="width: 100%; padding: 9px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
                                            </div>

                                            <div>
                                                <label
                                                    style="display: block; font-size: 12px; color: #475569; margin-bottom: 4px;">
                                                    تاريخ النهاية
                                                </label>
                                                <input type="date" name="end_date" value="{{ old('end_date') }}"
                                                    min="{{ now()->toDateString() }}" required
                                                    style="width: 100%; padding: 9px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
                                            </div>
                                        </div>

                                        <textarea name="message" placeholder="اكتب تفاصيل أو ملاحظات الحجز هنا..." required
                                            style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; resize: none; height: 65px; box-sizing: border-box;">{{ old('message') }}</textarea>

                                        <button type="submit"
                                            style="width: 100%; background: #0284c7; color: #fff; padding: 12px; border-radius: 6px; border: none; cursor: pointer; font-weight: 500; font-size: 14px;">
                                            📅 إرسال طلب استئجار
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('purchases.store', $car->id) }}" method="POST"
                                        style="display: flex; flex-direction: column; gap: 10px; margin: 0;">
                                        @csrf
                                        <textarea name="message" placeholder="اكتب رسالتك للبائع (مثلاً: أود معاينة السيارة)..." required
                                            style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; resize: none; height: 65px; box-sizing: border-box;"></textarea>
                                        <button type="submit"
                                            style="width: 100%; background: #0f172a; color: #fff; padding: 12px; border-radius: 6px; border: none; cursor: pointer; font-weight: 500; font-size: 14px;">
                                            🛒 إرسال طلب شراء
                                        </button>
                                    </form>
                                @endif
                            @else
                                <div
                                    style="text-align: center; padding: 12px; background: #f1f5f9; color: #64748b; border-radius: 6px; font-weight: 500; font-size: 14px;">
                                    هذا إعلانك الخاص
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                style="display: block; text-align: center; background: #0f172a; color: #fff; padding: 12px; border-radius: 6px; text-decoration: none; font-weight: 500; font-size: 14px;">
                                سجّل الدخول للطلب
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div class="panel"
                    style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                    <h3
                        style="margin-top: 0; margin-bottom: 20px; font-size: 18px; color: #1e293b; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px;">
                        مواصفات السيارة
                    </h3>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;">
                            <strong style="color: #64748b; display: block; font-size: 12px;">الماركة</strong>
                            <span style="color: #334155; font-weight: 600;">{{ $car->brand }}</span>
                        </div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;">
                            <strong style="color: #64748b; display: block; font-size: 12px;">الطراز</strong>
                            <span style="color: #334155; font-weight: 600;">{{ $car->model }}</span>
                        </div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;">
                            <strong style="color: #64748b; display: block; font-size: 12px;">سنة الصنع</strong>
                            <span style="color: #334155; font-weight: 600;">{{ $car->year }}</span>
                        </div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;">
                            <strong style="color: #64748b; display: block; font-size: 12px;">المسافة المقطوعة</strong>
                            <span style="color: #334155; font-weight: 600;">{{ $car->mileage ?? 'غير متوفر' }} كم</span>
                        </div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;">
                            <strong style="color: #64748b; display: block; font-size: 12px;">ناقل الحركة</strong>
                            <span style="color: #334155; font-weight: 600;">{{ $car->transmission ?? 'غير محدد' }}</span>
                        </div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;">
                            <strong style="color: #64748b; display: block; font-size: 12px;">نوع الوقود</strong>
                            <span style="color: #334155; font-weight: 600;">{{ $car->fuel ?? 'غير محدد' }}</span>
                        </div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;">
                            <strong style="color: #64748b; display: block; font-size: 12px;">الموقع</strong>
                            <span style="color: #334155; font-weight: 600;">{{ $car->city ?? 'غير محدد' }}</span>
                        </div>
                        <div style="background: #f8fafc; padding: 10px 14px; border-radius: 8px;">
                            <strong style="color: #64748b; display: block; font-size: 12px;">الحالة</strong>
                            <span style="color: #334155; font-weight: 600;">{{ $car->condition ?? 'مستعملة' }}</span>
                        </div>
                    </div>
                </div>

                <div class="panel"
                    style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                    <h3 style="margin-top: 0; margin-bottom: 12px; font-size: 18px; color: #1e293b;">وصف السيارة</h3>
                    <p style="color: #475569; margin: 0; line-height: 1.7; font-size: 14px;">
                        {{ $car->description ?? 'لا يوجد وصف مضاف لهذا الإعلان حالياً.' }}
                    </p>
                </div>
            </div>

        </div>
    </div>

    @if ($carImages->count() > 1)
        <script>
            function switchCarImage(btn) {
                const mainImg = document.getElementById('mainCarImage');
                if (!mainImg) return;
                mainImg.src = btn.dataset.src;

                document.querySelectorAll('.car-thumb-btn').forEach((el) => {
                    el.style.borderColor = '#e2e8f0';
                });
                btn.style.borderColor = '#0284c7';
            }
        </script>
    @endif
@endsection
