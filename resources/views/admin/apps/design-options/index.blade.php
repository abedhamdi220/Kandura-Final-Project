@extends('layouts.app')

@section('styles')
    {{-- استدعاء ملفات الستايل الخاصة بتصميم المتجر للحصول على شكل البطاقات --}}
    @vite(['resources/scss/light/assets/apps/ecommerce-shop.scss'])
    @vite(['resources/scss/dark/assets/apps/ecommerce-shop.scss'])

    {{-- استدعاء ملفات الستايل الخاصة بالفلاتر لتطابق التصميم الموحد --}}
    @vite(['resources/scss/light/assets/apps/invoice-list.scss'])
    @vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
    @vite(['resources/scss/light/assets/pages/customer-list.scss'])
    @vite(['resources/scss/dark/assets/pages/customer-list.scss'])

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background-color: #f1f2f3;
        }
        .card.style-6 {
            border: 1px solid #e0e6ed;
            transition: transform 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .card.style-6:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px -10px rgba(67, 97, 238, 0.36);
        }
        .card.style-6 .badge {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
        }
        body.dark .card.style-6 {
            border: 1px solid #1b2e4b;
            background: #191e3a;
        }
    </style>
@endsection

@section('content')
<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">

        <!-- Header & Create Button -->
        <div class="d-flex justify-content-between align-items-center mb-3 mt-3">
            <h4 class="mb-0">{{ $title ?? __('menu.Design Options') }}</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.design-options.create') }}" class="btn btn-primary">{{ __('menu.Create New') }}</a>
            </div>
        </div>

        <!-- Filter Section (Unified Style) -->
        <div class="widget-content widget-content-area br-8 mb-4">
            <form action="{{ route('admin.design-options.index') }}" method="GET" id="filterForm">
                <div class="filter-bar d-flex align-items-center flex-wrap gap-2">

                    {{-- Search with Icon --}}
                    <div class="filter-item input-with-icon flex-grow-1" style="min-width: 250px;">
                        <span class="search-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        </span>
                        <input type="text" name="search" class="form-control filter-input" value="{{ request('search') }}" placeholder="{{ __('menu.Search') }}...">
                    </div>

                    {{-- Type Filter --}}
                    <div class="filter-item" style="min-width: 150px;">
                        <select name="type" class="form-select filter-select" onchange="this.form.submit()">
                            <option value="">{{ __('menu.All Types') }}</option>
                            @foreach($types as $type)
                                <option value="{{ $type->value }}" {{ request('type') == $type->value ? 'selected' : '' }}>
                                    {{ $type->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Per Page Filter --}}
                    <div class="filter-item" style="width: 120px;">
                        <select name="per_page" class="form-select filter-select" onchange="this.form.submit()">
                            @foreach([12, 25, 50] as $count)
                                <option value="{{ $count }}" {{ request('per_page') == $count ? 'selected' : '' }}>{{ $count }} {{ __('menu.results') }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex gap-2 ms-auto">
                        <button type="submit" class="btn btn-outline-primary filter-btn">{{ __('menu.Filter') }}</button>
                        <a href="{{ route('admin.design-options.index') }}" class="btn btn-outline-secondary filter-btn">{{ __('menu.Reset') }}</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Grid Cards Section -->
        <div class="row">
            @forelse($Options as $option)
            <div class="col-xxl-2 col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 20 }}">
                <a class="card style-6 h-100" href="{{ route('admin.design-options.edit', $option->id) }}">

                    {{-- Badge for Type --}}
                    <span class="badge badge-primary">{{ $option->type->label() }}</span>

                    {{-- Image Handling --}}
                    @if($option->media)
                        <img src="{{ $option->image_url }}" class="card-img-top" alt="{{ $option->name }}">
                    @else
                        <img src="{{ asset('assets/img/no-image.png') }}" class="card-img-top" alt="no-img">
                    @endif

                    <div class="card-footer">
                        <div class="row align-items-center">
                            <div class="col-12 mb-2">
                                <b class="text-truncate d-block" title="{{ $option->name }}">{{ $option->name }}</b>
                                <small class="text-muted d-block text-truncate">{{ $option->getTranslation('name', 'en') }}</small>
                            </div>

                            <div class="col-7">
                                <div class="badge--group d-flex align-items-center">
                                    @if($option->is_active)
                                        <div class="badge badge-success badge-dot me-1"></div>
                                        <span class="small text-success">{{ __('menu.active') }}</span>
                                    @else
                                        <div class="badge badge-danger badge-dot me-1"></div>
                                        <span class="small text-danger">{{ __('menu.inactive') }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-5 text-end">
                                <span class="text-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center p-5">
                <div class="alert alert-light-warning d-inline-block px-5">
                    {{ __('menu.No Design Options Found') }}
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination Section -->
        <div class="row mb-5">
            <div class="col-12 mt-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="text-muted small">
                        @if($Options->total() > 0)
                            @php
                                $from = ($Options->currentPage() - 1) * $Options->perPage() + 1;
                                $to = min($Options->currentPage() * $Options->perPage(), $Options->total());
                            @endphp
                            {{ __('menu.showing_results', ['from' => $from, 'to' => $to, 'total' => $Options->total()]) }}
                        @endif
                    </div>
                    <div>
                        {{ $Options->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script type="module" src="{{ asset('plugins/src/global/vendors.min.js') }}"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            once: true
        });

        window.laravelData = {
            success: @json(session('success')),
            error: @json(session('error'))
        };

        if(window.laravelData.success) {
            Swal.fire({ icon: 'success', title: 'Success', text: window.laravelData.success, timer: 2000, showConfirmButton: false });
        }
    });
</script>
@endsection
