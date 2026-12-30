<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use App\Notifications\StatusAlert;
use App\Support\Price;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(Request $r, Car $car)
    {
        $data = $r->validate(['start_date' => 'required|date|after_or_equal:today', 'end_date' => 'required|date|after:start_date', 'note' => 'nullable|string|max:1000']);
        $start = CarbonImmutable::parse($data['start_date']);
        $end = CarbonImmutable::parse($data['end_date']);
        $days = (int)$start->diffInDays($end);
        if ($days < 1 || $days > 90) throw ValidationException::withMessages(['end_date' => 'مدة التأجير يجب أن تكون بين يوم واحد و90 يوماً.']);
        if ($car->user_id === $r->user()->id) abort(403);
        $booking = DB::transaction(function () use ($car, $r, $data, $days) {
            $locked = Car::query()->lockForUpdate()->findOrFail($car->id);
            if ($locked->status !== 'approved' || $locked->listing_type !== 'rent') throw ValidationException::withMessages(['start_date' => 'السيارة غير متاحة للتأجير.']);
            $hasConflict = Booking::query()->where('car_id', $locked->id)->where('status', 'confirmed')->where('start_date', '<', $data['end_date'])->where('end_date', '>', $data['start_date'])->exists();
            if ($hasConflict) throw ValidationException::withMessages(['start_date' => 'الفترة المختارة محجوزة مسبقاً.']);
            $total = Price::formatMinorUnits(Price::toMinorUnits((string)$locked->price) * $days);
            return Booking::create(['car_id' => $locked->id, 'user_id' => $r->user()->id, 'start_date' => $data['start_date'], 'end_date' => $data['end_date'], 'daily_rate' => $locked->price, 'total_price' => $total, 'status' => 'pending', 'note' => $data['note'] ?? null]);
        });
        $booking->car->owner->notify(new StatusAlert('طلب حجز جديد', 'وصلك طلب حجز للسيارة ' . $booking->car->title, route('advertiser.bookings')));
        return redirect()->route('bookings.index')->with('success', 'تم إرسال طلب الحجز، وبانتظار تأكيد المُعلن.');
    }
    public function index(Request $r)
    {
        return view('bookings.index', ['bookings' => $r->user()->bookings()->with('car.images')->latest()->paginate(12)]);
    }
    public function cancel(Request $r, Booking $booking)
    {
        abort_unless($booking->user_id === $r->user()->id, 403);
        if ($booking->status !== 'pending') return back()->withErrors(['booking' => 'يمكن إلغاء الطلبات المعلّقة فقط. تواصل مع المعلن بخصوص الحجز المؤكد.']);
        $booking->update(['status' => 'cancelled']);
        $booking->car->owner->notify(new StatusAlert('إلغاء طلب حجز', 'تم إلغاء طلب حجز للسيارة ' . $booking->car->title, route('advertiser.bookings')));
        return back()->with('success', 'تم إلغاء طلب الحجز.');
    }
}
