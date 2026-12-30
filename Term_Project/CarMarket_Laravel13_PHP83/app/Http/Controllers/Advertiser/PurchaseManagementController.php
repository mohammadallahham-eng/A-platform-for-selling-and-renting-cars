<?php

namespace App\Http\Controllers\Advertiser;

use App\Http\Controllers\Controller;
use App\Models\PurchaseRequest;
use App\Notifications\StatusAlert;
use Illuminate\Http\Request;

class PurchaseManagementController extends Controller
{
    public function index(Request $r)
    {
        return view('advertiser.purchases', ['requests' => PurchaseRequest::whereHas('car', fn($q) => $q->where('user_id', $r->user()->id))->with(['car', 'customer'])->latest()->paginate(20)]);
    }
    public function update(Request $r, PurchaseRequest $purchase)
    {
        $d = $r->validate(['status' => 'required|in:accepted,rejected']);
        abort_unless($purchase->car->user_id === $r->user()->id, 403);
        abort_unless($purchase->status === 'pending', 422, 'هذا الطلب تمت معالجته.');
        abort_unless($purchase->car->listing_type === 'sale', 422);
        $purchase->update(['status' => $d['status']]);
        $purchase->customer->notify(new StatusAlert($d['status'] === 'accepted' ? 'تم قبول الاستفسار' : 'تم رفض الاستفسار', 'السيارة: ' . $purchase->car->title, route('purchases.index')));
        return back()->with('success', 'تم تحديث الطلب. القبول لا يعني إتمام الدفع أو نقل الملكية.');
    }
}
