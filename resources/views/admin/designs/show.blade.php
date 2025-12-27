@extends('layouts.app')

@section('styles')

<link rel="stylesheet" href="{{asset('plugins/src/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/src/glightbox/glightbox.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/src/splide/splide.min.css')}}">
<!-- Adding Bootstrap Icons if not already present for stars -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

@vite(['resources/scss/light/assets/components/tabs.scss'])
@vite(['resources/scss/light/assets/components/accordions.scss'])
@vite(['resources/scss/light/assets/apps/ecommerce-details.scss'])
@vite(['resources/scss/dark/assets/components/tabs.scss'])
@vite(['resources/scss/dark/assets/components/accordions.scss'])
@vite(['resources/scss/dark/assets/apps/ecommerce-details.scss'])

<style>
    /* تنسيقات خاصة للوضع الليلي لأن هذا الملف لا يرث customer-list.scss */
    .card-review {
        background-color: #f8f9fa; /* فاتح افتراضي */
        border: none;
    }
    
    body.dark .card-review, body.layout-dark .card-review {
        background-color: #1b2e4b; /* داكن للوضع الليلي */
        color: #bfc9d4;
    }

    body.dark .text-dark, body.layout-dark .text-dark {
        color: #bfc9d4 !important; /* تحويل النصوص الداكنة إلى فاتحة */
    }
    
    body.dark .bg-light, body.layout-dark .bg-light {
        background-color: #1b2e4b !important;
    }
</style>
@endsection

@section('content')
<div class="row layout-top-spacing">

    <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-4">

        <div class="widget-content widget-content-area br-8">

            <div class="row justify-content-center">
                <div class="col-xxl-5 col-xl-6 col-lg-7 col-md-7 col-sm-9 col-12 pe-3">

                    <div id="design-media-slider" class="splide">
                        <div class="splide__track">
                            <ul class="splide__list">
                                @forelse ($design->media as $mediaItem)
                                <li class="splide__slide">
                                    <a href="{{ $mediaItem->getUrl() }}" class="glightbox" data-gallery="gallery">
                                        <img src="{{ $mediaItem->getUrl() }}" class="img-fluid" alt="  {{ __('menu.Design Image') }}">
                                    </a>
                                </li>
                                @empty
                                <li class="splide__slide">
                                    <img src="https://placehold.co/600x400/D9D9D9/333333?text=لا+يوجد+صورة" class="img-fluid" alt="{{ __('menu.No Design Images') }}">
                                </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                    <div id="design-media-thumbnails" class="splide mt-3">
                        <div class="splide__track">
                            <ul class="splide__list">
                                @forelse ($design->media as $mediaItem)
                                <li class="splide__slide">
                                    <img src="{{ $mediaItem->getUrl('thumb') }}" class="img-fluid border rounded cursor-pointer" alt="صورة مصغرة">
                                </li>
                                @empty
                                <li class="splide__slide">
                                    <img src="https://placehold.co/100x70/D9D9D9/333333?text=صورة+بديلة" class="img-fluid border rounded" alt="صورة مصغرة بديلة">
                                </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-7 col-xl-6 col-lg-5 col-md-5 col-sm-9 col-12 mt-sm-0 mt-3 align-self-center">

                    <div class="product-details-content">
                        <h3 class="product-title mb-3">{{ $design->name }}</h3>

                        <div class="review mb-3">
                            <p class="meta-price mb-0"><strong class="text-primary h2">{{ number_format($design->total_price, 2) }} {{ __('menu.SAR') }}</strong></p>
                            <!-- Average Rating Display Summary -->
                            @if($design->reviews->count() > 0)
                                <div class="d-flex align-items-center mt-2">
                                    <span class="text-warning me-2">
                                        <i class="bi bi-star-fill"></i> {{ number_format($design->reviews->avg('rating'), 1) }}
                                    </span>
                                    <span class="text-muted">({{ $design->reviews->count() }} {{ __('menu.Reviews') }})</span>
                                </div>
                            @endif
                        </div>
                        <p class="product-text mb-4">{{ $design->description }}</p>

                        <hr class="mb-4">

                        <div class="d-flex align-items-center mb-4">
                            <div class="product-quantity me-4">
                                <ul class="list-unstyled">
                                    <li class="d-flex justify-content-between align-items-center mb-2">
                                        <span><i class="bi bi-person-fill me-2 text-primary"></i> {{ __('menu.Customer Name') }}:</span>
                                        {{-- إزالة text-dark للسماح بالتكيف --}}
                                        <strong>{{ $design->customer->name ??   __('menu.Empty') }}</strong>
                                    </li>
                                    <li class="d-flex justify-content-between align-items-center mb-2">
                                        <span><i class="bi bi-fullscreen-exit me-2 text-primary"></i> {{ __('menu.Size') }}:</span>
                                        <strong>{{ $design->size->name ??   __('menu.Empty') }}</strong>
                                    </li>
                                    <li class="d-flex justify-content-between align-items-center mb-2">
                                        <span><i class="bi bi-palette-fill me-2 text-primary"></i> {{ __('menu.Design Options') }}:</span>
                                        <strong>{{ $design->options->pluck('name')->implode(', ') ?: __('menu.Empty')  }}</strong>
                                    </li>
                                    <li class="d-flex justify-content-between align-items-center mb-2">
                                        <span><i class="bi bi-calendar-check-fill me-2 text-primary"></i> {{ __('menu.Date Of Creat') }}:</span>
                                        <strong>{{ $design->created_at }}</strong>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="product-information-tabs mt-5">

                <div class="row">
                    <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <div class="default-accordion accordion-shadow">
                            <div class="accordion" id="DesignDetailsAccordion">

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            {{ __('menu.Design Notes') }}
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#DesignDetailsAccordion">
                                        <div class="accordion-body">
                                            <p>{{ $design->notes ??  __('menu.Thers Is No Aadditional Note For This Design') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                            {{ __('menu.Customer Information') }}
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#DesignDetailsAccordion">
                                        <div class="accordion-body">
                                            @if ($design->customer)
                                            <ul class="list-unstyled">
                                                <li><strong>{{ __('menu.Name') }}:</strong> {{ $design->customer->name }}</li>
                                                <li><strong> {{ __('menu.email') }}:</strong> {{ $design->customer->email ??  __('menu.Unknown')  }}</li>
                                                <li><strong> {{ __('menu.phone') }}:</strong> {{ $design->customer->phone ??  __('menu.Unknown')  }}</li>
                                            </ul>
                                            @else
                                            <p> {{ __('menu.There Is No Customer Information') }}.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- قسم التقييمات الجديد --}}
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingReviews">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseReviews" aria-expanded="false" aria-controls="collapseReviews">
                                            {{ __('menu.Reviews') }} 
                                            @if($design->reviews->count() > 0)
                                                <span class="badge badge-light-primary ms-2">{{ $design->reviews->count() }}</span>
                                            @endif
                                        </button>
                                    </h2>
                                    <div id="collapseReviews" class="accordion-collapse collapse" aria-labelledby="headingReviews" data-bs-parent="#DesignDetailsAccordion">
                                        <div class="accordion-body">
                                            @forelse($design->reviews as $review)
                                                {{-- استخدام كلاس card-review بدلاً من bg-light --}}
                                                <div class="card mb-3 shadow-sm card-review">
                                                    <div class="card-body p-3">
                                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                                            <div>
                                                                <h6 class="fw-bold mb-0">
                                                                    {{ $review->customer->name ?? $review->customer->profile->name ?? __('menu.Unknown') }}
                                                                </h6>
                                                                <small class="text-muted">{{ $review->created_at->format('Y-m-d H:i') }}</small>
                                                            </div>
                                                            <div class="text-warning">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    @if($i <= $review->rating)
                                                                        <i class="bi bi-star-fill"></i>
                                                                    @else
                                                                        <i class="bi bi-star"></i>
                                                                    @endif
                                                                @endfor
                                                            </div>
                                                        </div>
                                                        {{-- إزالة text-dark --}}
                                                        <p class="mb-0">{{ $review->comment }}</p>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="text-center py-4">
                                                    <i class="bi bi-chat-square-text text-muted fs-3"></i>
                                                    <p class="mt-2 text-muted">{{ __('menu.No reviews available for this design') }}</p>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                                {{-- نهاية قسم التقييمات --}}

                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>
@endsection

@section('scripts')

<script src="{{asset('plugins/src/global/vendors.min.js')}}"></script>
<script src="{{asset('plugins/src/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js')}}"></script>
<script src="{{asset('plugins/src/glightbox/glightbox.min.js')}}"></script>
<script src="{{asset('plugins/src/splide/splide.min.js')}}"></script>
@vite(['resources/js/apps/ecommerce-details.js'])
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mainSliderEl = document.getElementById('design-media-slider');
        const thumbnailSliderEl = document.getElementById('design-media-thumbnails');

        if (mainSliderEl && thumbnailSliderEl) {
            const mainSlider = new Splide(mainSliderEl, {
                type: 'fade'
                , heightRatio: 0.5
                , pagination: false
                , arrows: true
                , cover: true
            , });

            const thumbnailSlider = new Splide(thumbnailSliderEl, {
                rewind: true
                , fixedWidth: 100
                , fixedHeight: 70
                , isLoop: true
                , gap: 10
                , cover: true
                , pagination: false
                , isNavigation: true
                , focus: 'center'
                , breakpoints: {
                    600: {
                        fixedWidth: 60
                        , fixedHeight: 44
                    , }
                }
            });

            mainSlider.sync(thumbnailSlider);
            mainSlider.mount();
            thumbnailSlider.mount();
        }
        if (typeof GLightbox !== 'undefined') {
            GLightbox({
                selector: '.glightbox'
            , });
        }
    });

</script>
@endsection