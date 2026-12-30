<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function dashboard(Request $r)
    {
        $u = $r->user();
        return view('account.dashboard', ['myBookings' => $u->bookings()->count(), 'myRequests' => $u->purchaseRequests()->count(), 'myCars' => $u->cars()->count(), 'favoritesCount' => $u->favorites()->count(), 'recentNotifications' => $u->notifications()->latest()->limit(5)->get()]);
    }
    public function edit()
    {
        return view('account.profile');
    }
    public function update(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|min:2|max:100', 'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $r->user()->id], 'phone' => 'nullable|string|max:30']);
        $r->user()->update($d);
        return back()->with('success', 'تم تحديث بيانات الحساب.');
    }
    public function password(Request $r)
    {
        $d = $r->validate(['current_password' => 'required|current_password', 'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()]]);
        $r->user()->update(['password' => $d['password']]);
        return back()->with('success', 'تم تحديث كلمة المرور.');
    }
    public function notifications(Request $r)
    {
        return view('account.notifications', ['notifications' => $r->user()->notifications()->latest()->paginate(15)]);
    }
    public function markRead(Request $r, string $id)
    {
        $r->user()->notifications()->findOrFail($id)->markAsRead();
        return back();
    }
    public function favorites(Request $r)
    {
        return view('favorites.index', ['cars' => $r->user()->favorites()->with(['images', 'owner'])->where('status', 'approved')->paginate(9)]);
    }
    public function toggleFavorite(Request $r, \App\Models\Car $car)
    {
        abort_unless($car->status === 'approved', 404);
        $existing = $r->user()->favorites()->where('cars.id', $car->id)->exists();
        $existing ? $r->user()->favorites()->detach($car->id) : $r->user()->favorites()->syncWithoutDetaching([$car->id]);
        return back()->with('success', $existing ? 'أزيلت من المفضلة.' : 'أضيفت للمفضلة.');
    }
}
