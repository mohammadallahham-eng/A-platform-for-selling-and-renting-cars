<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\PurchaseRequest;
use App\Notifications\StatusAlert;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    public function store(Request $r, Car $car)
    {
        $data = $r->validate(['message' => 'required|string|min:10|max:2000']);
        abort_if($car->user_id === $r->user()->id, 403);
        if ($car->listing_type !== 'sale' || $car->status !== 'approved') throw ValidationException::withMessages(['message' => 'هذا الإعلان غير متاح للشراء.']);
        if (PurchaseRequest::where('car_id', $car->id)->where('user_id', $r->user()->id)->where('status', 'pending')->exists()) return back()->withErrors(['message' => 'لديك طلب معلّق لهذه السيارة.']);
        $p = PurchaseRequest::create(['car_id' => $car->id, 'user_id' => $r->user()->id, 'message' => $data['message']]);
        $car->owner->notify(new StatusAlert('طلب شراء جديد', 'وصلك استفسار شراء للسيارة ' . $car->title, route('advertiser.purchases')));
        return redirect()->route('purchases.index')->with('success', 'تم إرسال طلب الشراء للمعلن.');
    }
    public function index(Request $r)
    {
        return view('purchases.index', ['requests' => $r->user()->purchaseRequests()->with('car.images')->latest()->paginate(12)]);
    }
    public function cancel(Request $r, PurchaseRequest $purchase)
    {
        abort_unless($purchase->user_id === $r->user()->id, 403);
        abort_unless($purchase->status === 'pending', 422);
        $purchase->update(['status' => 'cancelled']);
        return back()->with('success', 'تم إلغاء الطلب.');
    }
}
