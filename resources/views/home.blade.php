@extends('layouts.app')

@section('content')

    <div class="position-relative text-white text-center overflow-hidden d-flex align-items-center" style="min-height: 660px;">
        <img src="{{ $heroData['bg_image'] }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" style="object-position: center 58%;" alt="البتراء">
        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"></div>

        <div class="container position-relative z-1 py-5 mt-5">
            <h1 class="display-5 fw-bold mb-3">{{ $heroData['title'] }}</h1>
            <p class="lead mb-4 mx-auto col-lg-8">{{ $heroData['subtitle'] }}</p>
            <a href="{{ route('sites.index') }}" class="btn btn-primary btn-lg px-4 py-2 fw-bold mt-5">ابدأ جولتك الآن</a>
        </div>
    </div>

    <div class="bg-body-secondary border-bottom py-3">
        <div class="container">
            <div class="row text-center g-2 fs-5">
                <div class="col-md-4 fw-bold text-secondary">{{ $stats['sites'] }}</div>
                <div class="col-md-4 fw-bold text-secondary">{{ $stats['visitors'] }}</div>
                <div class="col-md-4 fw-bold text-secondary">{{ $stats['heritage'] }}</div>
            </div>
        </div>
    </div>

    <section id="featured" class="container my-5 py-3">
        <h2 class="text-center fw-bold mb-5">أبرز المواقع السياحية</h2>

        <div class="row g-4">
            @forelse($sites as $site)
                <x-site-card :item="$site" />
            @empty
                <p class="text-center text-muted">لا توجد مواقع سياحية حالياً.</p>
            @endforelse
        </div>
    </section>

@endsection