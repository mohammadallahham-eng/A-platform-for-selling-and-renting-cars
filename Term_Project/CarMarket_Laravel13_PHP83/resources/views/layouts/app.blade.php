<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','CarMarket') — CarMarket</title>
<meta name="description" content="منصة بيع وتأجير السيارات، عرض السيارات والحجز وطلبات الشراء في مكان واحد.">

@if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
 @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
 <script defer src="{{ asset('js/site.js') }}"></script>
@endif
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
<div class="announcement">سيارتك الجاية أقرب مما بتتخيل — بيع، اشتري أو استأجر بثقة</div>
<header class="site-header"><div class="container header-inner">
  <a class="brand" href="{{ route('home') }}"><span class="brand-mark">C<span>✦</span></span> <span>Car<span class="brand-accent">Market</span><small>CAR SALES & RENTALS</small></span></a>
  <button type="button" class="mobile-toggle" aria-label="القائمة" aria-controls="nav-main" data-mobile-toggle>☰</button>
  <nav class="nav-main" id="nav-main" data-mobile-menu>
    <a class="{{ request()->routeIs('home','cars.*')?'active':'' }}" href="{{ route('cars.index') }}">استكشف السيارات</a>
    @auth
      <a href="{{ route('account.dashboard') }}">حسابي</a>
      <a href="{{ route('favorites.index') }}">المفضلة</a>
      @if(auth()->user()->isAdvertiser()) <a href="{{ route('advertiser.cars.index') }}">لوحة المُعلن</a> @endif
      @if(auth()->user()->isAdmin()) <a href="{{ route('admin.dashboard') }}">الإدارة</a> @endif
      <a href="{{ route('account.notifications') }}">التنبيهات @if(auth()->user()->unreadNotifications()->count()) <span class="count-badge">{{ auth()->user()->unreadNotifications()->count() }}</span> @endif</a>
      <form action="{{ route('logout') }}" method="post">@csrf<button class="nav-logout" type="submit">خروج</button></form>
    @else
      <a href="{{ route('login') }}">تسجيل الدخول</a><a class="nav-register" href="{{ route('register') }}">ابدأ الآن ←</a>
    @endauth
  </nav>
</div></header>
<main>
<div class="container flashes">
 @if(session('success')) <div role="status" class="alert success">✓ {{ session('success') }}</div> @endif
 @if(session('status')) <div role="status" class="alert success">{{ session('status') }}</div> @endif
 @if($errors->any()) <div role="alert" class="alert error"><strong>يرجى مراجعة البيانات:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
</div>
@yield('content')
</main>
<footer class="footer"><div class="container footer-inner"><div><strong>CarMarket</strong><p>شكرا لزيارتكم</p></div><div><a href="{{ route('cars.index') }}">السيارات</a><span>•</span><a href="{{ route('register') }}">إنشاء حساب</a><span>•</span><span>© {{ date('Y') }}</span></div></div></footer>
</body></html>
