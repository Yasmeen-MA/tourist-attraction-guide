
@extends('layouts.app')

@section('content')

<div class="container py-5">

    @if($site)

        <div class="row justify-content-center">
            <div class="col-lg-10">

                {{-- Site Image --}}
                <div class="mb-4">
                    <img
                        src="{{ $site['image'] }}"
                        alt="{{ $site['name'] }}"
                        class="img-fluid w-100 rounded-4 shadow"
                        style="height: 420px; object-fit: cover;"
                    >
                </div>

                {{-- Site Details --}}
                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body p-4 p-md-5">

                        <h1 class="fw-bold mb-3">
                            {{ $site['name'] }}
                        </h1>

                        <div class="d-flex flex-wrap gap-2 mb-4">

                            <span class="badge bg-success fs-6 p-2">
                                {{ $site['governorate'] }}
                            </span>

                            <span class="badge bg-primary fs-6 p-2">
                                @switch($site['region'])
                                    @case('north')
                                        الشمال
                                        @break
                                    @case('middle')
                                        الوسط
                                        @break
                                    @case('south')
                                        الجنوب
                                        @break
                                @endswitch
                            </span>

                            <span class="badge bg-warning text-dark fs-6 p-2">
                                @switch($site['type'])
                                    @case('historical')
                                        تاريخي
                                        @break
                                    @case('therapeutic')
                                        علاجي
                                        @break
                                    @case('natural')
                                        طبيعي
                                        @break
                                @endswitch
                            </span>

                        </div>

                        <hr>

                        <h4 class="fw-bold mb-3">
                            عن الموقع
                        </h4>

                        <p class="text-secondary fs-5 lh-lg">
                            {{ $site['description'] }}
                        </p>

                        <a href="{{ route('sites.index') }}"
                           class="btn btn-dark mt-4 px-4 py-2">
                            العودة إلى الوجهات السياحية
                        </a>

                    </div>
                </div>

            </div>
        </div>

    @else

        <div class="text-center py-5">

            <h2 class="fw-bold mb-3">
                عذراً، الموقع غير موجود
            </h2>

            <p class="text-secondary fs-5">
                لم نتمكن من العثور على الموقع السياحي المطلوب.
            </p>

            <a href="{{ route('sites.index') }}"
               class="btn btn-dark mt-3">
                العودة إلى الوجهات
            </a>

        </div>

    @endif

</div>

@endsection
