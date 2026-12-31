@extends('layouts.app')

@section('title', 'دليل المحافظات')

@section('content')

<div class="container py-5" dir="rtl">

    <h1 class="text-center mb-3">
        دليل المحافظات السياحية
    </h1>

    <p class="text-center text-muted mb-4">
        اكتشف المواقع السياحية في محافظات الأردن
    </p>

    <form method="GET"
          action="{{ route('governorates.index') }}"
          class="row g-3 mb-4">

        <div class="col-md-8">
            <label class="form-label">
                اختر المحافظة
            </label>

            <select name="governorate" class="form-select">

                <option value="">جميع المحافظات</option>

                @foreach($governorates as $governorate)
                    <option value="{{ $governorate }}"
                        {{ $selectedGovernorate == $governorate ? 'selected' : '' }}>
                        {{ $governorate }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">
                عرض المواقع
            </button>
        </div>

    </form>

    <p>عدد المواقع السياحية: {{ count($sites) }}</p>

    <div class="row g-4">

        @forelse($sites as $site)

            <div class="col-md-4">

                <div class="card h-100 shadow-sm">

                  @if(!empty($site['image']))
    <img src="{{ Str::startsWith($site['image'], ['http://', 'https://']) ? $site['image'] : asset('images/' . $site['image']) }}"
         class="card-img-top"
         alt="{{ $site['name'] }}"
         style="height: 220px; object-fit: cover;">
     @else
    <div class="bg-light d-flex align-items-center justify-content-center text-muted"
         style="height: 220px;">
        لا توجد صورة
    </div>
    @endif
                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $site['name'] }}
                        </h5>

                        <p class="text-muted">
                            المحافظة: {{ $site['governorate'] }}
                        </p>

                        <p class="card-text">
                            {{ $site['description'] }}
                        </p>

                        <a href="{{ route('sites.show', $site['id']) }}"
                           class="btn btn-outline-primary">
                            عرض التفاصيل
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <p class="text-center">
                لا توجد مواقع سياحية في هذه المحافظة.
            </p>

        @endforelse

    </div>

</div>

@endsection