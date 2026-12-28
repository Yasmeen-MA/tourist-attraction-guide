
@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0 rounded-3">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">تعديل الموقع السياحي</h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('sites.update', $site->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">اسم الموقع</label>
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $site->name) }}"
                            >
                            @error('name')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">المنطقة</label>
                            <select name="region" class="form-select">
                                <option value="north" {{ old('region', $site->region) == 'north' ? 'selected' : '' }}>الشمال</option>
                                <option value="middle" {{ old('region', $site->region) == 'middle' ? 'selected' : '' }}>الوسط</option>
                                <option value="south" {{ old('region', $site->region) == 'south' ? 'selected' : '' }}>الجنوب</option>
                            </select>
                            @error('region')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">نوع الموقع</label>
                            <select name="type" class="form-select">
                                <option value="natural" {{ old('type', $site->type) == 'natural' ? 'selected' : '' }}>طبيعي</option>
                                <option value="historical" {{ old('type', $site->type) == 'historical' ? 'selected' : '' }}>تاريخي</option>
                                <option value="therapeutic" {{ old('type', $site->type) == 'therapeutic' ? 'selected' : '' }}>علاجي</option>
                            </select>
                            @error('type')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">المحافظة</label>
                            <input
                                type="text"
                                name="governorate"
                                class="form-control"
                                value="{{ old('governorate', $site->governorate) }}"
                            >
                            @error('governorate')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">رابط الصورة</label>
                            <input
                                type="text"
                                name="image"
                                class="form-control"
                                value="{{ old('image', $site->image) }}"
                            >
                            @error('image')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الوصف</label>
                            <textarea
                                name="description"
                                class="form-control"
                                rows="4"
                            >{{ old('description', $site->description) }}</textarea>
                            @error('description')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                حفظ التعديلات
                            </button>

                            <a href="{{ route('sites.index') }}" class="btn btn-secondary">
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
