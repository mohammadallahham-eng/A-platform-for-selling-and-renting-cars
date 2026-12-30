<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    public function requestForm()
    {
        return view('auth.forgot');
    }
    public function send(Request $r)
    {
        $data = $r->validate(['email' => 'required|email']);
        $status = Password::sendResetLink($data);
        return back()->with('status', __($status));
    }
    public function resetForm(string $token, Request $r)
    {
        return view('auth.reset', ['token' => $token, 'email' => $r->query('email')]);
    }
    public function reset(Request $r)
    {
        $data = $r->validate(['token' => 'required', 'email' => 'required|email', 'password' => ['required', 'confirmed', PasswordRule::min(8)->mixedCase()->numbers()]]);
        $status = Password::reset($data, function ($user, $password) {
            $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
        });
        return $status === Password::PASSWORD_RESET ? redirect()->route('login')->with('success', 'تم تغيير كلمة المرور.') : back()->withErrors(['email' => __($status)]);
    }
}
