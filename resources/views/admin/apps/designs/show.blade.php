@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{asset('plugins/src/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/src/glightbox/glightbox.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/src/splide/splide.min.css')}}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

@vite(['resources/scss/light/assets/components/tabs.scss'])
@vite(['resources/scss/light/assets/components/accordions.scss'])
@vite(['resources/scss/light/assets/apps/ecommerce-details.scss'])
@vite(['resources/scss/dark/assets/components/tabs.scss'])
@vite(['resources/scss/dark/assets/components/accordions.scss'])
@vite(['resources/scss/dark/assets/apps/ecommerce-details.scss'])

{{-- استدعاء ملف الـ SCSS الجديد الذي أنشأناه --}}
@vite(['resources/scss/assets/custom/design-details.scss'])

@endsection

@section('content')
<div class="layout-px-spacing">
    
    <div class="row layout-top-spacing">
        
        <div class="col-12 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0 text-truncate" style="max-width: 80vw;">{{ $design->name }}</h3>
                    <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0 bg-transparent">
                            <li class="breadcrumb-item"><a href="{{ route('admin.designs.index') }}">{{ __('menu.Designs Managament') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">#{{ $design->id }}</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('admin.designs.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> {{ __('menu.Back') }}
                </a>
            </div>
        </div>

        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-4">
            <div class="widget-content widget-content-area br-8 p-4">

                <div class="row">
                    <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                        <div id="design-media-slider" class="splide main-slider mb-2">
                            <div class="splide__track">
                                <ul class="splide__list">
                                    @forelse ($design->media as $mediaItem)
                                    <li class="splide__slide">
                                        <a href="{{ $mediaItem->getUrl() }}" class="glightbox" data-gallery="gallery">
                                            <img src="{{ $mediaItem->getUrl() }}" alt="{{ __('menu.Design Image') }}">
                                        </a>
                                    </li>
                                    @empty
                                    <li class="splide__slide">
                                        <img src="https://placehold.co/600x400/e0e6ed/3b3f5c?text={{ __('menu.No photo') }}" alt="No Image">
                                    </li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                        <div id="design-media-thumbnails" class="splide thumbnail-slider">
                            <div class="splide__track">
                                <ul class="splide__list">
                                    @forelse ($design->media as $mediaItem)
                                    <li class="splide__slide">
                                        <img src="{{ $mediaItem->getUrl('thumb') }}" class="thumbnail-img cursor-pointer" alt="Thumbnail">
                                    </li>
                                    @empty
 
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>

                 
                    <div class="col-lg-6 col-md-12">
                        <div class="product-details-content ms-lg-4">
                            
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge {{ $design->is_active ? 'badge-light-success' : 'badge-light-danger' }} mb-2">
                                        {{ $design->is_active ? __('menu.active') : __('menu.inactive') }}
                                    </span>
                                    <h2 class="product-title display-6">{{ $design->name }}</h2>
                                </div>
                                <div class="text-end">
                                    <div class="product-price h3">{{ number_format($design->total_price, 2) }} <small class="fs-6 text-muted">{{ __('menu.SAR') }}</small></div>
                                </div>
                            </div>

             
                            @if($design->reviews->count() > 0)
                            <div class="d-flex align-items-center mb-4">
                                <div class="text-warning me-2 fs-5">
                                    @for($i=1; $i<=5; $i++)
                                        @if($i <= round($design->reviews->avg('rating')))
                                            <i class="bi bi-star-fill"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-muted">({{ $design->reviews->count() }} {{ __('menu.Reviews') }})</span>
                            </div>
                            @endif

                            <p class="product-text mb-4 text-muted" style="line-height: 1.6;">
                                {{ $design->description }}
                            </p>

                          
                            <div class="row g-3 mb-4">
                                <div class="col-6 col-md-6">
                                    <div class="info-box-item">
                                        <i class="bi bi-person text-primary mb-2 fs-4 d-block"></i>
                                        <span class="info-label">{{ __('menu.Customer Name') }}</span>
                                        <span class="info-value">{{ $design->customer->name ?? __('menu.Unknown') }}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-6">
                                    <div class="info-box-item">
                                        <i class="bi bi-aspect-ratio text-info mb-2 fs-4 d-block"></i>
                                        <span class="info-label">{{ __('menu.Size') }}</span>
                                        <span class="info-value">{{ $design->size->name ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="info-box-item">
                                        <i class="bi bi-layers text-warning mb-2 fs-4 d-block"></i>
                                        <span class="info-label">{{ __('menu.Design Options') }}</span>
                                        <span class="info-value">
                                            @if($design->options->count() > 0)
                                                @foreach($design->options as $option)
                                                    <span class="badge badge-light-secondary me-1 mb-1">{{ $option->name }}</span>
                                                @endforeach
                                            @else
                                                -
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-top">
                                <small class="text-muted d-block mb-1">
                                    <i class="bi bi-calendar3 me-1"></i> {{ __('menu.Date Of Creat') }}: {{ $design->created_at->format('Y-m-d h:i A') }}
                                </small>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="product-information-tabs mt-5">
                    <ul class="nav nav-tabs mb-3" id="designTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="notes-tab" data-bs-toggle="tab" data-bs-target="#notes" type="button" role="tab" aria-controls="notes" aria-selected="true">
                                <i class="bi bi-card-text me-2"></i>{{ __('menu.Design Notes') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="customer-tab" data-bs-toggle="tab" data-bs-target="#customer" type="button" role="tab" aria-controls="customer" aria-selected="false">
                                <i class="bi bi-person-badge me-2"></i>{{ __('menu.Customer Information') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab" aria-controls="reviews" aria-selected="false">
                                <i class="bi bi-star me-2"></i>{{ __('menu.Reviews') }} 
                                @if($design->reviews->count() > 0) <span class="badge bg-primary ms-1 rounded-pill">{{ $design->reviews->count() }}</span> @endif
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content p-3 border rounded" id="designTabsContent" style="border-color: var(--custom-border) !important;">
                        

                        <div class="tab-pane fade show active" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <h5 class="mb-3">{{ __('menu.Design Notes') }}</h5>
                            <p class="text-muted">{{ $design->notes ?? __('menu.Thers Is No Aadditional Note For This Design') }}</p>
                        </div>

                        <div class="tab-pane fade" id="customer" role="tabpanel" aria-labelledby="customer-tab">
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="list-group list-group-flush bg-transparent">
                                        <li class="list-group-item bg-transparent px-0 d-flex justify-content-between">
                                            <span class="fw-bold">{{ __('menu.Name') }}:</span>
                                            <span>{{ $design->customer->name ?? '-' }}</span>
                                        </li>
                                        <li class="list-group-item bg-transparent px-0 d-flex justify-content-between">
                                            <span class="fw-bold">{{ __('menu.email') }}:</span>
                                            <span>{{ $design->customer->email ?? '-' }}</span>
                                        </li>
                                        <li class="list-group-item bg-transparent px-0 d-flex justify-content-between">
                                            <span class="fw-bold">{{ __('menu.phone') }}:</span>
                                            <span>{{ $design->customer->phone ?? '-' }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                            <div class="row">
                                @forelse($design->reviews as $review)
                                <div class="col-md-6 mb-3">
                                    <div class="card-review p-3 h-100">
                                        <div class="d-flex justify-content-between mb-2">
                                            <h6 class="review-author fw-bold mb-0">
                                                {{ $review->customer->name ?? $review->customer->profile->name ?? __('menu.Unknown') }}
                                            </h6>
                                            <div class="text-warning small">
                                                @for($i=1; $i<=5; $i++)
                                                    <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                                @endfor
                                            </div>
                                        </div>
                                        <p class="review-text text-muted mb-2">{{ $review->comment }}</p>
                                        <small class="text-muted opacity-50">{{ $review->created_at->format('Y-m-d') }}</small>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12 text-center py-4">
                                    <i class="bi bi-chat-left-dots text-muted display-4 mb-3 d-block"></i>
                                    <p class="text-muted">{{ __('menu.No reviews available for this design') }}</p>
                                </div>
                                @endforelse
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
{{-- استدعاء ملف الـ JS الحالي الموجود لديك أصلاً --}}
@vite(['resources/js/apps/ecommerce-details.js'])
{{-- استدعاء ملف الـ JS الجديد الذي أنشأناه --}}
@vite(['resources/js/apps/custom-design-details.js'])
@endsection