<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }
    public function registerForm()
    {
        return view('auth.register');
    }
    public function register(Request $r)
    {
        $data = $r->validate(['name' => ['required', 'string', 'min:2', 'max:100'], 'email' => ['required', 'email', 'max:255', 'unique:users,email'], 'phone' => ['nullable', 'string', 'max:30'], 'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()], 'role' => ['required', 'in:customer,advertiser']]);
        $user = User::create($data);
        Auth::login($user);
        $r->session()->regenerate();
        return redirect()->route('account.dashboard')->with('success', 'تم إنشاء الحساب بنجاح.');
    }
    public function login(Request $r)
    {
        $credentials = $r->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (!Auth::attempt([...$credentials, 'is_active' => true], $r->boolean('remember'))) return back()->withErrors(['email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة، أو الحساب موقوف.'])->onlyInput('email');
        $r->session()->regenerate();
        return redirect()->intended(route('account.dashboard'));
    }
    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'تم تسجيل الخروج.');
    }
}
