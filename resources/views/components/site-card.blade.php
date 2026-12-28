@props(['item', 'showActions' => false])

@php
    $image = data_get($item, 'image');

    $imageUrl = $image
        ? (str_starts_with($image, 'http') ? $image : asset('images/' . $image))
        : null;

    $id = data_get($item, 'id');
    $name = data_get($item, 'name');
    $description = data_get($item, 'description');
@endphp

<div class="col-md-4">
    <div class="card h-100 shadow-sm border rounded-3 overflow-hidden">

        @if($imageUrl)
            <img src="{{ $imageUrl }}"
                 class="card-img-top object-fit-cover"
                 alt="{{ $name }}"
                 height="220">
        @endif

        <div class="card-body d-flex flex-column">

            <h5 class="card-title fw-bold">{{ $name }}</h5>

            <p class="card-text text-muted small flex-grow-1">
                {{ $description }}
            </p>

            <div class="mt-3 d-flex flex-column gap-2">

                <a href="{{ route('sites.show', $id) }}"
                   class="btn btn-outline-primary btn-sm w-100">
                    التفاصيل
                </a>

                @if($showActions)

       <a href="{{ route('sites.edit', $id) }}"
   class="btn btn-outline-primary btn-sm w-100">
    تعديل
</a>

                    <form action="{{ route('sites.destroy', $id) }}"
                          method="POST"
                          onsubmit="return confirm('هل أنت متأكد من حذف هذا الموقع؟');">

                        @csrf
                        @method('DELETE')
                       <button type="submit"
        class="btn btn-outline-primary btn-sm w-100">
    حذف
</button>
                    </form>

                @endif

            </div>
        </div>
    </div>
</div>
