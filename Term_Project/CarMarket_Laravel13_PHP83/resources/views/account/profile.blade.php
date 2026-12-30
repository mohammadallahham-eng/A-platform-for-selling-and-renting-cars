@extends('layouts.app')
@section('title','الملف الشخصي')
@section('content')
<div class="container page-pad"><div class="page-head">
    <div>
        <h1>الملف الشخصي</h1>
        <p>عدّل بيانات حسابك وكلمة المرور.</p>
    </div></div><div class="dashboard-columns">
        <div class="panel"><h2>بيانات الحساب</h2>
            <form action="{{ route('account.update') }}" method="post" class="stack-form">@csrf @method('PUT')
                <label>الاسم<input name="name" value="{{ old('name',auth()->user()->name) }}" required></label>
                <label>البريد الإلكتروني<input name="email" type="email" value="{{ old('email',auth()->user()->email) }}" required></label>
                <label>الهاتف<input name="phone" value="{{ old('phone',auth()->user()->phone) }}"></label>
                <button class="btn primary">حفظ التغييرات</button></form>
            </div><div class="panel">
                <h2>تغيير كلمة المرور</h2>
                <form action="{{ route('account.password') }}" method="post" class="stack-form">@csrf @method('PUT')
                    <label>كلمة المرور الحالية<input type="password" name="current_password" required></label>
                    <label>كلمة مرور جديدة<input type="password" name="password" required></label>
                    <label>تأكيد كلمة المرور الجديدة<input type="password" name="password_confirmation" required></label>
                    <button class="btn primary">تحديث كلمة المرور</button>
                </form>
            </div>
        </div>
    </div>
@endsection
