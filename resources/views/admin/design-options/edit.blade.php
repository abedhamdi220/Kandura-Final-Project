@extends('layouts.app')

@section('styles')
    @vite(['resources/scss/light/assets/forms/switches.scss'])
    @vite(['resources/scss/dark/assets/forms/switches.scss'])
    @vite(['resources/scss/light/assets/apps/ecommerce-create.scss'])
    @vite(['resources/scss/dark/assets/apps/ecommerce-create.scss'])
@endsection

@section('content')
<div class="row mb-4 layout-spacing layout-top-spacing">

    <div class="col-xxl-9 col-xl-12 col-lg-12 col-md-12 col-sm-12">
        <form action="{{ route('admin.design-options.update', $designOption->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="widget-content widget-content-area ecommerce-create-section">

                <div class="row mb-4">
                    <div class="col-sm-12">
                        <h4 class="mb-4">{{ __('menu.Edit Information') }}</h4>
                    </div>
                <div class="col-md-6 mb-4">
                        <label for="name_ar">{{ __('menu.Name (Arabic)') }}</label>
                        <input type="text" class="form-control @error('name.ar') is-invalid @enderror" id="name_ar" name="name[ar]" value="{{ old('name.ar', $designOption->getTranslation('name', 'ar')) }}" placeholder="اسم الخيار">
                        @error('name.ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="name_en">{{ __('menu.Name (English)') }}</label>
                        <input type="text" class="form-control @error('name.en') is-invalid @enderror" id="name_en" name="name[en]" value="{{ old('name.en', $designOption->getTranslation('name', 'en')) }}" placeholder="Option Name">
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
                                <option value="{{ $type->value }}" {{ old('type', $designOption->type->value) == $type->value ? 'selected' : '' }}>
                                    {{ $type->label() }} ({{ $type->value }})
                                </option>
                            @endforeach
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="price_adjustment">{{ __('menu.Price Adjustment') }}</label>
                        <input type="number" step="0.01" class="form-control @error('price_adjustment') is-invalid @enderror" id="price_adjustment" name="price_adjustment" value="{{ old('price_adjustment', $designOption->price_adjustment) }}">
                        @error('price_adjustment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>

            <div class="widget-content widget-content-area ecommerce-create-section mt-4">
                <div class="row">
                    <div class="col-md-12">
                        <div class="switch form-switch-custom switch-inline form-switch-success">
                            <input class="switch-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $designOption->is_active) ? 'checked' : '' }}>
                            <label class="switch-label" for="is_active">{{ __('menu.Is Active') }}</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-sm-12">
                    <button class="btn btn-primary w-100">{{ __('menu.Update Design Option') }}</button>
                </div>
            </div>

        </form>
    </div>
</div>
@endsection
