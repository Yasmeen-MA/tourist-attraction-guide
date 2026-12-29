@extends('layouts.app')

@section('content')
    <div class="container py-5">

        <h1 class="text-center fw-bold mb-4">المواقع السياحية في الأردن</h1>
        <div class="text-end mb-4">
    <a href="{{ route('sites.create') }}" class="btn btn-primary">
        + إضافة موقع سياحي جديد
    </a>
</div>

        <form method="GET" action="{{ route('sites.index') }}" class="row g-3 mb-5">

            <div class="col-md-5">
                <label class="form-label">المنطقة</label>
                <select name="region" class="form-select">
                    <option value="">كل المناطق</option>
                    <option value="north" {{ $selectedRegion == 'north' ? 'selected' : '' }}>الشمال</option>
                    <option value="middle" {{ $selectedRegion == 'middle' ? 'selected' : '' }}>الوسط</option>
                    <option value="south" {{ $selectedRegion == 'south' ? 'selected' : '' }}>الجنوب</option>
                </select>
            </div>

            <div class="col-md-5">
                <label class="form-label">نوع الموقع</label>
                <select name="type" class="form-select">
                    <option value="">كل الأنواع</option>
                    <option value="historical" {{ $selectedType == 'historical' ? 'selected' : '' }}>تاريخي</option>
                    <option value="therapeutic" {{ $selectedType == 'therapeutic' ? 'selected' : '' }}>علاجي</option>
                    <option value="natural" {{ $selectedType == 'natural' ? 'selected' : '' }}>طبيعي</option>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">تصفية</button>
            </div>

        </form>

        <div class="row g-4">
            @forelse($sites as $site)
                <x-site-card :item="$site" />
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">لا توجد مواقع تطابق خيارات البحث.</p>
                </div>
            @endforelse
        </div>

    </div>
@endsection