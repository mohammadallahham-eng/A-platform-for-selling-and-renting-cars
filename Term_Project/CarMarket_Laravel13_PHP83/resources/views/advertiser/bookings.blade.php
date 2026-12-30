@extends('layouts.app')
@section('title', 'حجوزات العملاء')
@section('content')
    <div class="container page-pad">
        <div class="page-head">
            <div>
                <h1>طلبات تأجير السيارات</h1>
                <p>تأكيد الحجوزات يتم بعد التحقق من عدم تداخل التواريخ مع أي حجز مؤكد.</p>
            </div>
        </div>
        <div class="tabs"><a href="{{ route('advertiser.cars.index') }}">إعلاناتي</a><a class="active"
                href="{{ route('advertiser.bookings') }}">طلبات التأجير</a><a href="{{ route('advertiser.purchases') }}">طلبات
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
                    @forelse($bookings as $b)
                        <tr>
                            <td><strong>{{ $b->car->title }}</strong><small class="block muted">{{ $b->customer->name }} —
                                    {{ $b->customer->email }}</small>
                                @if ($b->note)
                                    <small class="block">{{ $b->note }}</small>
                                @endif
                            </td>
                            <td>{{ $b->start_date->format('Y-m-d') }} إلى {{ $b->end_date->format('Y-m-d') }}</td>
                            <td>{{ number_format((float) $b->total_price, 3) }} ل.س</td>
                            <td><span
                                    class="status {{ $b->status }}">{{ ['pending' => 'معلّق', 'confirmed' => 'مؤكد', 'rejected' => 'مرفوض', 'cancelled' => 'ملغي', 'completed' => 'مكتمل'][$b->status] }}</span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    @if ($b->status === 'pending')
                                        <form method="post" action="{{ route('advertiser.bookings.update', $b) }}">@csrf
                                            @method('PATCH')<input type="hidden" name="status" value="confirmed"><button
                                                class="btn small primary">تأكيد</button></form>
                                        <form method="post" action="{{ route('advertiser.bookings.update', $b) }}">@csrf
                                            @method('PATCH')<input type="hidden" name="status" value="rejected"><button
                                                class="btn small danger">رفض</button></form>
                                    @elseif($b->status === 'confirmed')
                                        <form method="post" action="{{ route('advertiser.bookings.update', $b) }}">@csrf
                                            @method('PATCH')<input type="hidden" name="status" value="completed"><button
                                                class="btn small">إنهاء بعد تاريخ الحجز</button></form>
                                    @endif
                                </div>
                            </td>
                    </tr>@empty<tr>
                            <td colspan="5" class="muted">ما في حجوزات لسياراتك.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination-wrap">{{ $bookings->links('pagination::tailwind') }}</div>
        </div>
    </div>
@endsection
