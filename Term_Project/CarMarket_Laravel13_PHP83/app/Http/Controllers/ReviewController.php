<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $r, Car $car)
    {
        $data = $r->validate(['rating' => 'required|integer|min:1|max:5', 'comment' => 'nullable|string|max:1500']);
        abort_if($car->user_id === $r->user()->id, 403);
        $eligible = $car->bookings()->where('user_id', $r->user()->id)->where('status', 'completed')->exists() || $car->purchaseRequests()->where('user_id', $r->user()->id)->where('status', 'accepted')->exists();
        abort_unless($eligible, 403, 'التقييم متاح فقط بعد حجز مكتمل أو طلب شراء مقبول.');
        Review::updateOrCreate(['car_id' => $car->id, 'user_id' => $r->user()->id], $data);
        return back()->with('success', 'تم حفظ تقييمك.');
    }
}
