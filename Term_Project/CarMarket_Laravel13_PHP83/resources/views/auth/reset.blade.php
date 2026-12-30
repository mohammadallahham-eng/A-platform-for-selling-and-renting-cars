@extends('layouts.app')
@section('title','تعيين كلمة مرور جديدة')
@section('content')
<section class="auth-wrap"><div class="auth-box"><h1>تعيين كلمة المرور</h1><form action="{{ route('password.update') }}" method="post" class="stack-form">@csrf<input type="hidden" name="token" value="{{ $token }}"><label>البريد الإلكتروني<input type="email" name="email" value="{{ old('email',$email) }}" required></label><label>كلمة المرور الجديدة<input name="password" type="password" required></label><label>تأكيد كلمة المرور<input name="password_confirmation" type="password" required></label><button class="btn primary">حفظ كلمة المرور</button></form></div></section>
@endsection
