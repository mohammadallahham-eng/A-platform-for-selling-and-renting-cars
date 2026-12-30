<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
  public function index(Request $r)
  {
    $q = Car::query()->with(['images', 'owner'])->where('status', 'approved');
    $filters = $r->validate(['q' => 'nullable|string|max:100', 'listing_type' => 'nullable|in:sale,rent', 'condition' => 'nullable|in:new,used', 'brand' => 'nullable|string|max:90', 'city' => 'nullable|string|max:100', 'min_price' => 'nullable|numeric|min:0', 'max_price' => 'nullable|numeric|min:0', 'min_year' => 'nullable|integer|min:1980|max:2100', 'max_year' => 'nullable|integer|min:1980|max:2100', 'sort' => 'nullable|in:newest,price_asc,price_desc,year_desc']);
    if ($v = $filters['q'] ?? null) $q->where(fn($sub) => $sub->where('title', 'like', '%' . $v . '%')->orWhere('brand', 'like', '%' . $v . '%')->orWhere('model', 'like', '%' . $v . '%'));
    foreach (['listing_type', 'condition', 'brand', 'city'] as $f) if (!empty($filters[$f])) $q->where($f, $filters[$f]);
    foreach (['min_price' => '>=', 'max_price' => '<=', 'min_year' => '>=', 'max_year' => '<='] as $f => $op) if (isset($filters[$f]) && $filters[$f] !== '') $q->where(str_contains($f, 'price') ? 'price' : 'year', $op, $filters[$f]);
    $sort = $filters['sort'] ?? 'newest';
    match ($sort) {
      'price_asc' => $q->orderBy('price')->latest('id'),
      'price_desc' => $q->orderByDesc('price')->latest('id'),
      'year_desc' => $q->orderByDesc('year')->latest('id'),
      default => $q->latest()
    };
    return view('cars.index', ['cars' => $q->paginate(9)->withQueryString(), 'filters' => $filters]);
  }
  public function show(Request $r, Car $car)
  {
    $hasPreviousRequest = $r->user() && (
      $car->bookings()->where('user_id', $r->user()->id)->exists()
      || $car->purchaseRequests()->where('user_id', $r->user()->id)->exists()
    );
    if (!in_array($car->status, ['approved', 'sold'], true) && $r->user()?->id !== $car->user_id && !$r->user()?->isAdmin() && !$hasPreviousRequest) abort(404);
    $car->load(['images', 'owner', 'reviews.author']);
    $isFavorite = $r->user()?->favorites()->where('cars.id', $car->id)->exists() ?? false;
    $canReview = $r->user() && $r->user()->id !== $car->user_id && (
      $car->bookings()->where('user_id', $r->user()->id)->where('status', 'completed')->exists() ||
      $car->purchaseRequests()->where('user_id', $r->user()->id)->where('status', 'accepted')->exists()
    );
    return view('cars.show', compact('car', 'isFavorite', 'canReview'));
  }
}
