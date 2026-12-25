@props(['item'])

@php
    $imageUrl = str_starts_with($item->image ?? '', 'http')
        ? $item->image
        : asset('images/' . $item->image);
@endphp

<div class="col-md-4">
    <div class="card h-100 shadow-sm border rounded-3 overflow-hidden">
        <img src="{{ $imageUrl }}"
             class="card-img-top object-fit-cover"
             alt="{{ $item->name }}"
             height="220">

        <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold">{{ $item->name }}</h5>

            <p class="card-text text-muted small flex-grow-1">
                {{ $item->description }}
            </p>

            <div class="mt-3">
                <a href="{{ route('sites.show', $item->id) }}"
                   class="btn btn-outline-primary btn-sm px-3 w-100">
                    التفاصيل
                </a>
            </div>
        </div>
    </div>
</div>