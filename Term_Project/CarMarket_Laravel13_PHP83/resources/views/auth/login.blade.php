@extends('layouts.app')
@section('title','تسجيل الدخول')
@section('content')
<section class="auth-wrap"><div class="auth-box"><span class="eyebrow dark">أهلاً برجعتك</span><h1>سجّل دخولك</h1><p>ادخل على حسابك لتتابع حجوزاتك وإعلاناتك.</p><form method="post" action="{{ route('login.submit') }}" class="stack-form">@csrf<label>البريد الإلكتروني<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></label><label>كلمة المرور<input name="password" type="password" autocomplete="current-password" required></label><div class="inline-between"><label class="checkbox-line"><input type="checkbox" name="remember" value="1"> تذكرني</label><a href="{{ route('password.request') }}">نسيت كلمة المرور؟</a></div><button class="btn primary full">دخول ←</button></form><p class="auth-foot">ما عندك حساب؟ <a href="{{ route('register') }}">أنشئ حساب مجاناً</a></p></div></section>
@endsection
