@extends('layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('plugins/src/table/datatable/datatables.css') }}">
    @vite(['resources/scss/light/assets/apps/invoice-list.scss'])
    @vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
    @vite(['resources/scss/light/assets/pages/customer-list.scss'])
    @vite(['resources/scss/dark/assets/pages/customer-list.scss'])
    <style>
        .card-img-top-placeholder {
            background-color: #f8f9fa;
        }
        body.dark .card-img-top-placeholder {
            background-color: #1b2e4b;
            color: #bfc9d4;
        }
        /* تحسين مظهر النجوم */
        .rating-stars i {
            font-size: 0.8rem;
        }
    </style>
@endsection
@section('content')
<div class="layout-px-spacing">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('menu.Designs Managament') }}</h4>
    </div>

    <div class="row layout-top-spacing">
        <div class="col-12">
            <div class="widget-content widget-content-area br-6">
                
                {{-- Unified Filter Bar --}}
                <form action="{{ route('admin.designs.index') }}" method="GET" class="mb-3" id="filterForm">
                    <div class="filter-bar">
                        {{-- Search --}}
                        <div class="filter-item input-with-icon">
                            <span class="search-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            </span>
                            <input type="text" name="search" class="form-control filter-input" value="{{ request('search') }}" placeholder="{{ __('menu.Search Design...') }}">
                        </div>

                        {{-- Size Filter --}}
                        <div class="filter-item">
                            <select name="size_id" class="form-select filter-select">
                                <option value="">{{ __('menu.All Sizes') }}</option>
                                @foreach($sizes as $size)
                                <option value="{{ $size->id }}" {{ request('size_id') == $size->id ? 'selected' : '' }}>
                                    {{ $size->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Type Filter --}}
                        <div class="filter-item">
                            <select name="option_id" class="form-select filter-select">
                                <option value="">{{ __('menu.All Types') }}</option>
                                @foreach($designOptions as $option)
                                <option value="{{ $option->id }}" {{ request('option_id') == $option->id ? 'selected' : '' }}>
                                    {{ $option->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Price Range (Simplified for Bar layout) --}}
                        <div class="filter-item" style="min-width: 140px;">
                             <input type="number" name="min_price" class="form-control filter-input" placeholder="{{ __('menu.Min Price') }}" value="{{ request('min_price') }}">
                        </div>
                         <div class="filter-item" style="min-width: 140px;">
                             <input type="number" name="max_price" class="form-control filter-input" placeholder="{{ __('menu.Max Price') }}" value="{{ request('max_price') }}">
                        </div>


                        {{-- Buttons --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary filter-btn">{{ __('menu.Filter') }}</button>
                            <a href="{{ route('admin.designs.index') }}" class="btn btn-outline-secondary filter-btn">{{ __('menu.Reset') }}</a>
                        </div>
                    </div>
                </form>

                @if(isset($designs) && $designs->count())
                <div class="row row-cols-1 row-cols-md-3 g-4 mt-2">
                    @foreach($designs as $design)
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 transition-zoom">
                            @php
                            $media = optional($design->media->first());
                            $imageUrl = $media ? $media->getUrl() : null;
                            $avgRating = $design->reviews->avg('rating');
                            $reviewCount = $design->reviews->count();
                            @endphp

                            <div class="position-relative overflow-hidden rounded-top">
                                @if($imageUrl)
                                <img src="{{ $imageUrl }}" class="card-img-top object-fit-cover transition-scale" style="height: 200px;" alt="{{ $design->name }}">
                                @else
                                <div class="card-img-top card-img-top-placeholder d-flex align-items-center justify-content-center" style="height:200px;">
                                    <span class="text-muted"><i class="bi bi-image"></i> {{ __('menu.No photo') }}</span>
                                </div>
                                @endif

                                <span class="position-absolute top-0 end-0 m-2 badge {{ $design->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $design->is_active ?  __('menu.active')  : __('menu.inactive') }}
                                </span>
                            </div>

                            <div class="card-body d-flex flex-column p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title text-truncate fw-bold mb-0" style="max-width: 70%;">{{ $design->name }}</h5>
                                    <strong class="text-primary">{{ number_format($design->total_price ?? 0, 2) }} <small>{{ __('menu.SAR') }}</small></strong>
                                </div>
                                
                                {{-- Rating Section Added Here --}}
                                <div class="mb-2 d-flex align-items-center rating-stars">
                                    <div class="text-warning me-1">
                                        @for($i=1; $i<=5; $i++)
                                            @if($i <= round($avgRating))
                                                <i class="bi bi-star-fill"></i>
                                            @else
                                                <i class="bi bi-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="text-muted small" style="font-size: 0.75rem;">({{ $reviewCount }})</span>
                                </div>

                                <p class="card-text text-muted small mb-3 flex-grow-1">
                                    {{ Str::limit($design->description ?? '', 80) }}
                                </p>
                                
                                <div class="bg-light rounded p-2 mb-3 small">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted"><i class="bi bi-person me-1"></i> {{ __('menu.Customer') }}</span>
                                        <span class="fw-semibold">{{ optional($design->customer)->name ??  __('menu.Unknown')  }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted"><i class="bi bi-aspect-ratio me-1"></i> {{ __('menu.Size') }}</span>
                                        <span class="fw-semibold">{{ optional($design->size)->name ?? '-' }}</span>
                                    </div>
                                </div>

                                <div class="mt-auto d-grid">
                                    <a href="{{ route('admin.designs.show', $design->id) }}" class="btn btn-outline-primary btn-sm">
                                        {{ __('menu.showing details') }}
                                    </a>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top text-muted small d-flex justify-content-between py-2">
                                <span><i class="bi bi-clock"></i> {{ optional($design->created_at)->format('Y-m-d') }}</span>
                                <span>#{{ $design->id }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $designs->appends(request()->query())->links() }}
                </div>
                @else
                <div class="alert alert-info d-flex align-items-center mt-3" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <div>
                        {{ __('menu.there is no  record match your search.') }}
                        <a href="{{ route('admin.designs.index') }}" class="alert-link"> {{ __('menu.All') }}</a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script type="module" src="{{ asset('plugins/src/global/vendors.min.js') }}"></script>
<script type="module" src="{{ asset('plugins/src/table/datatable/datatables.js') }}"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    window.laravelData = {
        success: @json(session('success')),
        error: @json(session('error'))
    };
</script>
@vite(['resources/js/pages/customer-list.js'])
@endsection