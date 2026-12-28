@extends('layouts.app')

@section('content')

<div class="container py-5" dir="rtl">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4 p-md-5">

                    <h2 class="fw-bold text-center mb-4">
                        إضافة موقع سياحي جديد
                    </h2>

                    <form action="{{ route('sites.store') }}" method="POST">
                        @csrf

                        {{-- Site Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">اسم الموقع</label>
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                placeholder="أدخل اسم الموقع السياحي"
                                required
                            >
                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Region --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">المنطقة</label>
                            <select name="region" class="form-select" required>
                                <option value="">اختر المنطقة</option>
                                <option value="north" {{ old('region') == 'north' ? 'selected' : '' }}>الشمال</option>
                                <option value="middle" {{ old('region') == 'middle' ? 'selected' : '' }}>الوسط</option>
                                <option value="south" {{ old('region') == 'south' ? 'selected' : '' }}>الجنوب</option>
                            </select>
                            @error('region')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Site Type --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">نوع الموقع</label>
                            <select name="type" class="form-select" required>
                                <option value="">اختر النوع</option>
                                <option value="historical" {{ old('type') == 'historical' ? 'selected' : '' }}>تاريخي</option>
                                <option value="therapeutic" {{ old('type') == 'therapeutic' ? 'selected' : '' }}>علاجي</option>
                                <option value="natural" {{ old('type') == 'natural' ? 'selected' : '' }}>طبيعي</option>
                            </select>
                            @error('type')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Governorate --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">المحافظة</label>
                            <input
                                type="text"
                                name="governorate"
                                class="form-control"
                                value="{{ old('governorate') }}"
                                placeholder="مثال: إربد"
                                required
                            >
                            @error('governorate')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Image URL --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">رابط الصورة</label>
                            <input
                                type="url"
                                name="image"
                                class="form-control"
                                value="{{ old('image') }}"
                                placeholder="https://example.com/image.jpg"
                                required
                            >
                            <small class="text-muted">
                                أدخل رابط صورة مباشر للموقع السياحي.
                            </small>
                            @error('image')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">الوصف</label>
                            <textarea
                                name="description"
                                class="form-control"
                                rows="4"
                                placeholder="اكتب وصفاً للموقع السياحي..."
                                required
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success px-4">
                                إضافة الموقع
                            </button>

                            <a href="{{ route('sites.index') }}"
                               class="btn btn-secondary px-4">
                                إلغاء
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
