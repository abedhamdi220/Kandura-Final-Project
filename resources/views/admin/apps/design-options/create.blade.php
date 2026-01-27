@extends('layouts.app')

@section('styles')
    @vite(['resources/scss/light/assets/forms/switches.scss'])
    @vite(['resources/scss/dark/assets/forms/switches.scss'])
    @vite(['resources/scss/light/assets/apps/ecommerce-create.scss'])
    @vite(['resources/scss/dark/assets/apps/ecommerce-create.scss'])
    
    {{-- إضافة ستايل لرفع الملفات إذا رغبت --}}
    <style>
        .image-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
            display: none;
            border: 2px solid #e0e6ed;
        }
    </style>
@endsection

@section('content')
<div class="row mb-4 layout-spacing layout-top-spacing">

    <div class="col-xxl-9 col-xl-12 col-lg-12 col-md-12 col-sm-12">
        {{-- إضافة enctype="multipart/form-data" ضروري جداً لرفع الملفات --}}
        <form action="{{ route('admin.design-options.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="widget-content widget-content-area ecommerce-create-section">

                <div class="row mb-4">
                    <div class="col-sm-12">
                        <h4 class="mb-4">{{ __('menu.General Information') }}</h4>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="name_ar">{{ __('menu.Name (Arabic)') }}</label>
                        <input type="text" class="form-control @error('name.ar') is-invalid @enderror" id="name_ar" name="name[ar]" value="{{ old('name.ar') }}" placeholder="اسم الخيار">
                        @error('name.ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="name_en">{{ __('menu.Name (English)') }}</label>
                        <input type="text" class="form-control @error('name.en') is-invalid @enderror" id="name_en" name="name[en]" value="{{ old('name.en') }}" placeholder="Option Name">
                        @error('name.en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-4">
                        <label for="type">{{ __('menu.Type') }}</label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type">
                            <option value="">{{ __('menu.Choose Type...') }}</option>
                            @foreach($types as $type)
                                <option value="{{ $type->value }}" {{ old('type') == $type->value ? 'selected' : '' }}>
                                    {{ $type->label() }} ({{ $type->value }})
                                </option>
                            @endforeach
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- حقل رفع الصورة --}}
                    <div class="col-md-6 mb-4">
                        <label for="image">{{ __('menu.Image') }}</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <img id="preview-img" src="#" alt="Preview" class="image-preview">
                    </div>
                </div>

            </div>

            <div class="widget-content widget-content-area ecommerce-create-section mt-4">
                <div class="row">
                    <div class="col-md-12">
                        <div class="switch form-switch-custom switch-inline form-switch-success">
                            <input class="switch-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
                            <label class="switch-label" for="is_active">{{ __('menu.Is Active') }}</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-sm-12">
                    <button class="btn btn-success w-100">{{ __('menu.Create Design Option') }}</button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('preview-img');
            output.src = reader.result;
            output.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection