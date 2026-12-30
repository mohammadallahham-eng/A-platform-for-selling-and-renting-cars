@extends('layouts.app')
@section('title', 'طلبات شراء العملاء')
@section('content')
    <div class="container page-pad">
        <div class="page-head">
            <div>
                <h1>طلبات شراء السيارات</h1>
                <p>قبول طلب الشراء يعني الموافقة على التواصل، وليس تحصيل المال أو نقل الملكية.</p>
            </div>
        </div>
        <div class="tabs"><a href="{{ route('advertiser.cars.index') }}">إعلاناتي</a><a
                href="{{ route('advertiser.bookings') }}">طلبات التأجير</a><a class="active"
                href="{{ route('advertiser.purchases') }}">طلبات الشراء</a></div>
        <div class="panel table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>السيارة</th>
                        <th>العميل</th>
                        <th>الرسالة</th>
                        <th>الحالة</th>
                        <th>الإجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $p)
                        <tr>
                            <td>{{ $p->car->title }}</td>
                            <td>{{ $p->customer->name }}<small class="block muted">{{ $p->customer->email }}</small></td>
                            <td>{{ $p->message }}</td>
                            <td><span
                                    class="status {{ $p->status }}">{{ ['pending' => 'معلّق', 'accepted' => 'مقبول', 'rejected' => 'مرفوض', 'cancelled' => 'ملغي'][$p->status] }}</span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    @if ($p->status === 'pending')
                                        <form method="post" action="{{ route('advertiser.purchases.update', $p) }}">@csrf
                                            @method('PATCH')<input type="hidden" name="status" value="accepted"><button
                                                class="btn small primary">قبول</button></form>
                                        <form method="post" action="{{ route('advertiser.purchases.update', $p) }}">@csrf
                                            @method('PATCH')<input type="hidden" name="status" value="rejected"><button
                                                class="btn small danger">رفض</button></form>
                                    @endif
                                </div>
                            </td>
                    </tr>@empty<tr>
                            <td colspan="5" class="muted">لا توجد طلبات شراء حالياً.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination-wrap">{{ $requests->links('pagination::tailwind') }}</div>
        </div>
    </div>
@endsection
