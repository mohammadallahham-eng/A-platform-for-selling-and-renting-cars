<?php

namespace App\Http\Controllers\Advertiser;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Notifications\StatusAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingManagementController extends Controller
{
  public function index(Request $r)
  {
    return view('advertiser.bookings', ['bookings' => Booking::whereHas('car', fn($q) => $q->where('user_id', $r->user()->id))->with(['car', 'customer'])->latest()->paginate(20)]);
  }
  public function update(Request $r, Booking $booking)
  {
    $data = $r->validate(['status' => 'required|in:confirmed,rejected,completed']);
    abort_unless($booking->car->user_id === $r->user()->id, 403);
    $new = $data['status'];
    $booking = DB::transaction(function () use ($booking, $new) {
      $car = Car::query()->lockForUpdate()->findOrFail($booking->car_id);
      $b = Booking::query()->lockForUpdate()->findOrFail($booking->id);
      if ($new === 'completed') {
        if ($b->status !== 'confirmed') throw ValidationException::withMessages(['status' => 'يمكن إنهاء حجز مؤكد فقط.']);
        if ($b->end_date->isFuture()) throw ValidationException::withMessages(['status' => 'لا يمكن إنهاء الحجز قبل تاريخ نهايته.']);
      } else {
        if ($b->status !== 'pending') throw ValidationException::withMessages(['status' => 'هذا الطلب لم يعد معلّقاً.']);
        if ($new === 'confirmed') {
          if ($car->listing_type !== 'rent' || $car->status !== 'approved') throw ValidationException::withMessages(['status' => 'السيارة غير متاحة حالياً.']);
          if ($b->start_date->toDateString() < now()->toDateString()) throw ValidationException::withMessages(['status' => 'لا يمكن تأكيد حجز بدأ بالفعل.']);
          $overlap = Booking::where('car_id', $car->id)->where('id', '!=', $b->id)->where('status', 'confirmed')->where('start_date', '<', $b->end_date->toDateString())->where('end_date', '>', $b->start_date->toDateString())->exists();
          if ($overlap) throw ValidationException::withMessages(['status' => 'لا يمكن تأكيد الحجز: توجد فترة متداخلة مؤكدة بالفعل.']);
        }
      }
      $b->update(['status' => $new]);
      return $b;
    });
    $labels = ['confirmed' => 'تم تأكيد حجزك', 'rejected' => 'تم رفض طلب حجزك', 'completed' => 'اكتمل الحجز'];
    $booking->customer->notify(new StatusAlert($labels[$new], 'السيارة: ' . $booking->car->title, route('bookings.index')));
    return back()->with('success', 'تم تحديث حالة الحجز.');
  }
}
