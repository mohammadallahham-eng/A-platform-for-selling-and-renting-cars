@extends('layouts.app')
@section('title','استعادة كلمة المرور')
@section('content')
<section class="auth-wrap"><div class="auth-box"><h1>استعادة كلمة المرور</h1><p>رح يوصلك رابط لإعادة تعيين كلمة المرور إذا كان الإيميل مسجلاً. ببيئة التطوير الروابط بتظهر في ملف السجل.</p><form action="{{ route('password.email') }}" method="post" class="stack-form">@csrf<label>البريد الإلكتروني<input type="email" name="email" value="{{ old('email') }}" required></label><button class="btn primary">إرسال رابط الاستعادة</button></form></div></section>
@endsection
