@extends('layouts.app')
@section('title','حسابي')
@section('content')
<div class="container page-pad">
    <div class="page-head">
        <div>
            <span class="eyebrow dark">لوحة حسابك</span>
            <h1>أهلاً، {{ auth()->user()->name }} 👋</h1>
            <p>كل نشاطاتك على المنصة بمكان واحد.</p>
        </div><a class="btn secondary" href="{{ route('account.profile') }}">إعدادات الحساب</a>
    </div>
    <div class="stat-grid"><div class="stat">
        <small>حجوزاتي</small>
        <strong>{{ $myBookings }}</strong>
        <a href="{{ route('bookings.index') }}">استعرض ←</a>
    </div>
    <div class="stat">
        <small>طلبات الشراء</small>
        <strong>{{ $myRequests }}</strong>
        <a href="{{ route('purchases.index') }}">استعرض ←</a>
    </div>
    <div class="stat"><small>المفضلة</small>
        <strong>{{ $favoritesCount }}</strong>
        <a href="{{ route('favorites.index') }}">استعرض ←</a>
    </div><div class="stat"><small>إعلاناتي</small>
        <strong>{{ $myCars }}</strong>
        @if(auth()->user()->isAdvertiser())
        <a href="{{ route('advertiser.cars.index') }}">استعرض ←</a>
        @endif
    </div>
</div>
<div class="dashboard-columns"><div class="panel">
    <h2>اختصارات سريعة</h2>
    <div class="quick-links">
        <a href="{{ route('cars.index') }}">🚘 تصفح السيارات <span>↖</span></a>
        <a href="{{ route('bookings.index') }}">📅 حجوزاتي <span>↖</span></a>
        <a href="{{ route('purchases.index') }}">✉ طلبات الشراء <span>↖</span></a>
        @if(auth()->user()->isAdvertiser())
        <a href="{{ route('advertiser.cars.create') }}">＋ نشر إعلان جديد <span>↖</span></a>
        @endif @if(auth()->user()->isAdmin())<a href="{{ route('admin.dashboard') }}">⚙ لوحة الإدارة <span>↖</span>
        </a>
        @endif
    </div>
</div>
<div class="panel">
    <h2>آخر التنبيهات</h2>
    @forelse($recentNotifications as $n)<div class="notification-mini">
        <strong>{{ $n->data['title']??'تنبيه' }}</strong>
        <p>{{ $n->data['body']??'' }}</p>
    </div>
    @empty
    <p class="muted">ما في تنبيهات حالياً.</p>
    @endforelse
    <a href="{{ route('account.notifications') }}" class="text-link">عرض كل التنبيهات ←</a>
</div>
</div>
</div>
@endsection
