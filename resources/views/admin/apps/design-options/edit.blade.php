@extends('layouts.app')

@section('styles')
@vite(['resources/scss/light/assets/forms/switches.scss'])
@vite(['resources/scss/dark/assets/forms/switches.scss'])
@vite(['resources/scss/light/assets/apps/ecommerce-create.scss'])
@vite(['resources/scss/dark/assets/apps/ecommerce-create.scss'])

<style>
    .image-preview {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        margin-top: 10px;
        border: 2px solid #e0e6ed;
    }
    /* تحسين بصري للحقول المقفولة */
    .form-control[readonly], .form-select:disabled, .switch-input:disabled {
        background-color: #f3f4f6 !important;
        cursor: not-allowed;
        color: #6b7280;
    }
</style>


@endsection

@section('content')

<div class="row mb-4 layout-spacing layout-top-spacing">

<div class="col-xxl-9 col-xl-12 col-lg-12 col-md-12 col-sm-12">
    <form action="{{ route('admin.design-options.update', $designOption->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="widget-content widget-content-area ecommerce-create-section">

            <div class="row mb-4">
                <div class="col-sm-12">
                    <h4 class="mb-4">{{ __('menu.Edit Information') }}</h4>
                </div>

                <!-- الاسم بالعربية - للقراءة فقط -->
                <div class="col-md-6 mb-4">
                    <label for="name_ar">{{ __('menu.Name (Arabic)') }}</label>
                    <input type="text" class="form-control" id="name_ar" name="name[ar]" value="{{ old('name.ar', $designOption->getTranslation('name', 'ar')) }}" readonly>
                </div>

                <!-- الاسم بالإنجليزية - للقراءة فقط -->
                <div class="col-md-6 mb-4">
                    <label for="name_en">{{ __('menu.Name (English)') }}</label>
                    <input type="text" class="form-control" id="name_en" name="name[en]" value="{{ old('name.en', $designOption->getTranslation('name', 'en')) }}" readonly>
                </div>
            </div>

            <div class="row mb-4">
                <!-- النوع - للقراءة فقط (مع حقل مخفي لإرسال القيمة) -->
                <div class="col-md-6 mb-4">
                    <label for="type">{{ __('menu.Type') }}</label>
                    <select class="form-select" id="type_select" disabled>
                        @foreach($types as $type)
                            <option value="{{ $type->value }}" {{ old('type', $designOption->type->value) == $type->value ? 'selected' : '' }}>
                                {{ $type->label() }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="type" value="{{ $designOption->type->value }}">
                </div>

                <!-- الصورة - الحقل الوحيد القابل للتعديل -->
                <div class="col-md-6 mb-4">
                    <label for="image">{{ __('menu.Image') }} <span class="badge badge-info ml-2">{{ __('menu.Editable') }}</span></label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="mt-2">
                        <p class="text-muted mb-1 small">{{ __('menu.Current Image') }}:</p>
                        <img id="preview-img" src="{{ $designOption->image_url }}" alt="Preview" class="image-preview">
                    </div>
                </div>
            </div>

        </div>

        <div class="widget-content widget-content-area ecommerce-create-section mt-4">
            <div class="row">
                <div class="col-md-12">
                    <!-- الحالة - للقراءة فقط (مع حقل مخفي لإرسال القيمة) -->
                    <div class="switch form-switch-custom switch-inline form-switch-success">
                        <input class="switch-input" type="checkbox" role="switch" id="is_active_check" {{ old('is_active', $designOption->is_active) ? 'checked' : '' }} disabled>
                        <label class="switch-label" for="is_active_check">{{ __('menu.Is Active') }}</label>
                        <input type="hidden" name="is_active" value="{{ $designOption->is_active ? '1' : '0' }}">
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

<script>
/**
* وظيفة لمعاينة الصورة المختارة قبل الرفع
*/
function previewImage(event) {
var reader = new FileReader();
reader.onload = function(){
var output = document.getElementById('preview-img');
output.src = reader.result;
output.style.display = 'block';
};
if(event.target.files[0]) {
reader.readAsDataURL(event.target.files[0]);
}
}
</script>

@endsection
