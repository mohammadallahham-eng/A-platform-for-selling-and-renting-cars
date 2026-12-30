@extends('layouts.app')
@section('title','طلبات الشراء')
@section('content')
<div class="container page-pad">
    <div class="page-head">
        <div>
            <h1>طلبات الشراء</h1>
            <p>هاي الطلبات للتواصل المبدئي، ما فيها دفع إلكتروني.</p>
        </div>
        <a class="btn secondary" href="{{ route('cars.index',['listing_type'=>'sale']) }}">سيارات للبيع</a>
    </div>

    <div class="panel table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>السيارة</th>
                    <th>الرسالة</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $p)
                <tr>
                    <td><a href="{{ route('cars.show',$p->car) }}">{{ $p->car->title }}</a></td>
                    <td>{{ \Illuminate\Support\Str::limit($p->message,85) }}</td>
                    <td>
                        <span class="status {{ $p->status }}">
                            {{ ['pending'=>'معلق','accepted'=>'مقبول','rejected'=>'مرفوض','cancelled'=>'ملغي'][$p->status] }}
                        </span>
                    </td>
                    <td>{{ $p->created_at->format('Y-m-d') }}</td>
                    <td>
                        @if($p->status === 'pending')
                            <!-- هنا يمكنك وضع زر إلغاء الطلب أو الفورم الخاص به بشكل صحيح -->
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center;">لا توجد طلبات شراء حالياً.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- أزرار التنقل بين الصفحات (Pagination) في المكان الصحيح خارج الجدول -->
    <div style="margin-top: 20px;">
        {{ $requests->links('pagination::tailwind') }}
    </div>
</div>
@endsection