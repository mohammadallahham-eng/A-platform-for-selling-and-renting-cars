<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\PurchaseRequest;
use App\Models\User;
use App\Notifications\StatusAlert;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', ['users' => User::count(), 'cars' => Car::count(), 'pendingCars' => Car::where('status', 'pending')->count(), 'bookings' => Booking::count(), 'purchaseRequests' => PurchaseRequest::count(), 'latestCars' => Car::with('owner')->latest()->limit(8)->get()]);
    }
    public function cars(Request $r)
    {
        $q = Car::with(['images', 'owner'])->latest();
        if ($r->filled('status') && in_array($r->query('status'), ['pending', 'approved', 'rejected', 'archived', 'sold'], true)) $q->where('status', $r->query('status'));
        return view('admin.cars', ['cars' => $q->paginate(20)->withQueryString()]);
    }
    public function moderate(Request $r, Car $car)
    {
        $d = $r->validate(['status' => 'required|in:approved,rejected', 'moderation_note' => 'nullable|string|max:1000']);
        if (!in_array($car->status, ['pending', 'approved', 'rejected'], true)) return back()->withErrors(['status' => 'لا يمكن مراجعة إعلان مؤرشف أو مباع.']);
        $car->update(['status' => $d['status'], 'moderation_note' => $d['moderation_note'] ?? null, 'approved_at' => $d['status'] === 'approved' ? now() : null]);
        $car->owner->notify(new StatusAlert($d['status'] === 'approved' ? 'تم قبول إعلانك' : 'تم رفض إعلانك', 'الإعلان: ' . $car->title, route('advertiser.cars.index')));
        return back()->with('success', 'تمت مراجعة الإعلان.');
    }
    public function users(Request $r)
    {
        return view('admin.users', ['users' => User::latest()->paginate(20)]);
    }
    public function updateUser(Request $r, User $user)
    {
        abort_if($user->isAdmin(), 403, 'لا يمكن تعديل حسابات الإدارة من هذه الشاشة.');
        $d = $r->validate(['role' => 'required|in:customer,advertiser', 'is_active' => 'required|boolean']);
        $user->update($d);
        return back()->with('success', 'تم تحديث حساب المستخدم.');
    }
}
