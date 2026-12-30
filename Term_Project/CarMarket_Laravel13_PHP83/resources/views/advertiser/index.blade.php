@extends('layouts.app')
@section('title','إعلاناتي')
@section('content')
<div class="container page-pad">
    <div class="page-head">
        <div><span class="eyebrow dark">لوحة المُعلن</span><h1>إدارة إعلاناتك</h1>
            <p>تابع حالة الإعلانات، واحجز المواعيد، وردّ على طلبات العملاء.</p></div>
        <a class="btn primary" href="{{ route('advertiser.cars.create') }}">＋ إعلان جديد</a></div>
<div class="tabs"><a class="active" href="{{ route('advertiser.cars.index') }}">إعلاناتي</a>
    <a href="{{ route('advertiser.bookings') }}">طلبات التأجير</a>
    <a href="{{ route('advertiser.purchases') }}">طلبات الشراء</a></div>
<div class="panel table-scroll">
    <table class="data-table"><thead><tr><th>الإعلان</th><th>نوعه</th><th>السعر</th><th>الحالة</th><th>التحكم</th></tr></thead>
        <tbody>@forelse($cars as $car)<tr><td><a href="{{ route('cars.show',$car) }}">{{ $car->title }}</a>
            <small class="block muted">{{ $car->brand }} / {{ $car->year }}</small>@if($car->moderation_note)<small class="block muted">ملاحظة الإدارة: {{ $car->moderation_note }}</small>
            @endif</td><td>{{ $car->listing_type==='rent'?'تأجير':'بيع' }}</td>
            <td>{{ number_format((float)$car->price, 0) }} ل.س</td>
            <td><span class="status {{ $car->status }}">{{ ['pending'=>'قيد المراجعة','approved'=>'منشور','rejected'=>'مرفوض','archived'=>'مؤرشف','sold'=>'مباع'][$car->status] }}</span>
            </td><td><div class="row-actions"><a href="{{ route('advertiser.cars.edit',$car) }}" class="btn small secondary">تعديل</a>
                @if(in_array($car->status,['pending','approved','rejected']))<form method="post" action="{{ route('advertiser.cars.archive',$car) }}" data-confirm="أرشفة الإعلان؟">@csrf 
                    @method('PATCH')<button class="btn small danger">أرشفة</button></form>@endif 
                    @if(in_array($car->status,['archived','rejected']))<form method="post" action="{{ route('advertiser.cars.reactivate',$car) }}">@csrf @method('PATCH')<button class="btn small">إعادة تقديم</button></form>@endif
                     @if($car->status==='approved' && $car->listing_type==='sale')<form method="post" action="{{ route('advertiser.cars.sold',$car) }}" data-confirm="هل تم بيع السيارة فعلاً؟">@csrf @method('PATCH')<button class="btn small">تم البيع</button></form>@endif</div></td></tr>@empty
                     <tr><td colspan="5" class="muted">ما عندك إعلانات بعد. ابدأ بإعلانك الأول!</td></tr>@endforelse</tbody></table>
                     <div class="pagination-wrap">{{ $cars->links('pagination::tailwind') }}</div></div></div>
@endsection
