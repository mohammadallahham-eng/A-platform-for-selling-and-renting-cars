@extends('layouts.app')
@section('title','المفضلة')
@section('content')
<div class="container page-pad">
    <div class="page-head">
        <div>
            <h1>سياراتي المفضلة</h1>
            <p>إعلانات حفظتها للرجوع إلها لاحقاً.</p>
        </div>
    </div>
    
    @if($cars->count())
        <div class="car-grid">
            @foreach($cars as $car)
                @include('partials.car-card')
            @endforeach
        </div>
        
        <div class="pagination-wrap">
            {{ $cars->links('pagination::tailwind') }}
        </div>
    @else
        <div class="empty-state">
            <h2>المفضلة فاضية حالياً</h2>
            <a href="{{ route('cars.index') }}" class="btn primary">شوف السيارات المتاحة</a>
        </div>
    @endif
</div>
@endsection