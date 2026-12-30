<?php

namespace App\Http\Controllers\Advertiser;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class CarManagementController extends Controller
{
    public function index(Request $r)
    {
        return view('advertiser.index', ['cars' => $r->user()->cars()->with('images')->latest()->paginate(12)]);
    }
    public function create()
    {
        return view('advertiser.form', ['car' => new Car()]);
    }
    private function validated(Request $r): array
    {
        return $r->validate([
            'title' => 'required|string|min:8|max:180',
            'brand' => 'required|string|max:90',
            'model' => 'required|string|max:90',
            'year' => 'required|integer|min:1980|max:2100',
            'condition' => 'required|in:new,used',
            'listing_type' => 'required|in:sale,rent',
            'price' => 'required|numeric|gt:0|max:9999999999',
            'mileage' => 'required|integer|min:0|max:9999999',
            'city' => 'required|string|max:100',
            'description' => 'required|string|min:20|max:10000',
            'transmission' => 'required|in:automatic,manual',
            'fuel' => 'required|in:petrol,diesel,hybrid,electric',
            'images' => 'sometimes|array|max:6',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'delete_images' => 'sometimes|array',
            'delete_images.*' => 'integer',
        ]);
    }
    private function saveImages(Request $r, Car $car): void
    {
        foreach ($r->file('images', []) as $idx => $image) {
            $path = $image->store('cars/' . $car->id, 'public');
            $car->images()->create(['path' => $path, 'position' => (int)($car->images()->max('position') ?? 0) + 1]);
        }
    }
    public function store(Request $r)
    {
        $validated = $this->validated($r);
        $car = $r->user()->cars()->create([...Arr::except($validated, ['images', 'delete_images']), 'status' => 'pending', 'currency' => 'ل.س']);
        $this->saveImages($r, $car);
        return redirect()->route('advertiser.cars.index')->with('success', 'تم إرسال الإعلان للمراجعة.');
    }
    public function edit(Request $r, Car $car)
    {
        $this->owns($r, $car);
        $car->load('images');
        return view('advertiser.form', compact('car'));
    }
    private function owns(Request $r, Car $car): void
    {
        abort_unless($car->user_id === $r->user()->id, 403);
    }
    public function update(Request $r, Car $car)
    {
        $this->owns($r, $car);
        $validated = $this->validated($r);
        $removes = $validated['delete_images'] ?? [];
        if (count($removes) !== count(array_unique($removes))) throw ValidationException::withMessages(['delete_images' => 'لا يمكن تكرار نفس الصورة.']);
        if ($car->images()->count() - count($removes) + count($r->file('images', [])) > 6) throw ValidationException::withMessages(['images' => 'الحد الأقصى هو 6 صور لكل إعلان.']);
        $imagesToRemove = $car->images()->whereIn('id', $removes)->get();
        if ($imagesToRemove->count() !== count($removes)) abort(422, 'صورة غير صالحة.');
        if ($car->listing_type !== $validated['listing_type'] && $car->bookings()->whereIn('status', ['pending', 'confirmed'])->exists()) throw ValidationException::withMessages(['listing_type' => 'لا يمكن تغيير نوع الإعلان بسبب وجود حجوزات مرتبطة.']);
        $car->update([...Arr::except($validated, ['images', 'delete_images']), 'status' => 'pending', 'approved_at' => null, 'moderation_note' => null]);
        foreach ($imagesToRemove as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }
        $this->saveImages($r, $car);
        return redirect()->route('advertiser.cars.index')->with('success', 'تم حفظ التعديلات وإعادة الإعلان للمراجعة.');
    }
    public function archive(Request $r, Car $car)
    {
        $this->owns($r, $car);
        $car->update(['status' => 'archived', 'approved_at' => null]);
        return back()->with('success', 'تم أرشفة الإعلان مع الحفاظ على سجلات الطلبات.');
    }
    public function reactivate(Request $r, Car $car)
    {
        $this->owns($r, $car);
        abort_unless(in_array($car->status, ['archived', 'rejected'], true), 422);
        $car->update(['status' => 'pending', 'moderation_note' => null]);
        return back()->with('success', 'تم إرسال الإعلان للمراجعة مرة أخرى.');
    }
    public function sold(Request $r, Car $car)
    {
        $this->owns($r, $car);
        abort_unless($car->listing_type === 'sale' && $car->status === 'approved', 422);
        $car->update(['status' => 'sold']);
        return back()->with('success', 'تم تعليم السيارة كمباعة.');
    }
}
