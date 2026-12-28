@props(['item'])

@php
    $imageUrl = $item['image'] ?? '';

    if (!empty($imageUrl) && !str_starts_with($imageUrl, 'http')) {
        $imageUrl = asset('images/' . $imageUrl);
    }
@endphp

<div class="col-md-4">
    <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden">

        @if(!empty($imageUrl))
            <img
                src="{{ $imageUrl }}"
                class="card-img-top"
                alt="{{ $item['name'] }}"
                style="height: 220px; object-fit: cover;"
                onerror="this.style.display='none';"
            >
        @else
            <div class="bg-light d-flex align-items-center justify-content-center"
                 style="height: 220px;">
                <span class="text-muted">لا توجد صورة</span>
            </div>
        @endif

        <div class="card-body d-flex flex-column">

            <h5 class="card-title fw-bold">
                {{ $item['name'] }}
            </h5>

            <p class="card-text text-muted small flex-grow-1">
                {{ $item['description'] }}
            </p>

            <div class="mt-3">
                <a href="{{ route('sites.show', $item['id']) }}"
                   class="btn btn-outline-primary w-100">
                    التفاصيل
                </a>
            </div>

        </div>
    </div>
</div>
