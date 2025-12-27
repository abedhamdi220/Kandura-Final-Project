@extends('layouts.app')
@section('styles')
<link rel="stylesheet" href="{{ asset('plugins/src/table/datatable/datatables.css') }}">
@vite(['resources/scss/light/assets/apps/invoice-list.scss'])
@vite(['resources/scss/dark/assets/apps/invoice-list.scss'])

{{-- إضافة ملفات الـ Customer List لتوحيد التصميم --}}
@vite(['resources/scss/light/assets/pages/customer-list.scss'])
@vite(['resources/scss/dark/assets/pages/customer-list.scss'])
<style>
    /* تنسيق إضافي لصور التصاميم لضمان ظهورها بشكل جيد في الوضعين */
    .card-img-top-placeholder {
        background-color: #f8f9fa;
    }
    body.dark .card-img-top-placeholder {
        background-color: #1b2e4b;
        color: #bfc9d4;
    }
</style>
@endsection
@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0"> {{ __('menu.Designs Managament') }}</h2>
    </div>

    <div class="card mb-4">
        {{-- تمت إزالة bg-white للسماح للثيم بالتحكم في لون الخلفية --}}
        <div class="card-header">
            <h5 class="mb-0"> {{ __('menu.Filtering and Search') }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.designs.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">{{ __('menu.Search') }}</label>
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder=" ...{{ __('menu.Design Name') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">{{ __('menu.Size') }}</label>
                        <select name="size_id" class="form-control">
                            <option value="">{{ __('menu.All') }}</option>
                            @foreach($sizes as $size)
                            <option value="{{ $size->id }}" {{ request('size_id') == $size->id ? 'selected' : '' }}>
                                {{ $size->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label"> {{ __('menu.Design Type') }}</label>
                        <select name="option_id" class="form-control">
                            <option value="">{{ __('menu.All') }}</option>
                            @foreach($designOptions as $option)
                            <option value="{{ $option->id }}" {{ request('option_id') == $option->id ? 'selected' : '' }}>
                                {{ $option->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label"> {{ __('menu.Price Range') }}</label>
                        <div class="input-group">
                            <input type="number" name="min_price" class="form-control" placeholder="{{ __('menu.From') }}" value="{{ request('min_price') }}">
                            <span class="input-group-text">-</span>
                            <input type="number" name="max_price" class="form-control" placeholder="{{ __('menu.To') }}" value="{{ request('max_price') }}">
                        </div>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <div class="w-100 d-flex gap-2 flex-column flex-sm-row">
                            <button type="submit" class="btn btn-primary w-100">{{ __('menu.Search') }}</button>
                            <a href="{{ route('admin.designs.index') }}" class="btn btn-secondary w-100 text-nowrap">{{ __('menu.cancel') }}</a>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

    @if(isset($designs) && $designs->count())
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach($designs as $design)
        <div class="col">
            <div class="card h-100 shadow-sm">
                @php
                $media = optional($design->media->first());
                $imageUrl = $media ? $media->getUrl() : null;
                @endphp

                <div class="position-relative">
                    @if($imageUrl)
                    <img src="{{ $imageUrl }}" class="card-img-top object-fit-cover" style="height: 200px;" alt="{{ $design->name }}">
                    @else
                    {{-- تم استبدال bg-light بـ card-img-top-placeholder --}}
                    <div class="card-img-top card-img-top-placeholder d-flex align-items-center justify-content-center" style="height:200px;">
                        <span class="text-muted"><i class="bi bi-image"></i> {{ __('menu.No photo') }}</span>
                    </div>
                    @endif

                    <span class="position-absolute top-0 end-0 m-2 badge {{ $design->is_active ? 'bg-success' : 'bg-danger' }}">
                        {{ $design->is_active ?  __('menu.active')  : __('menu.inactive') }}
                    </span>
                </div>

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-truncate">{{ $design->name }}</h5>
                    <p class="card-text text-muted small mb-3">
                        {{ Str::limit($design->description ?? '', 80) }}
                    </p>

                    {{-- تم استبدال bg-light بـ bg-subtle-custom --}}
                    <ul class="list-unstyled mb-3 small bg-subtle-custom p-2 rounded">
                        <li class="d-flex justify-content-between mb-1">
                            <span>: {{ __('menu.Customer') }}</span>
                            <strong>{{ optional($design->customer)->name ??  __('menu.Unknown')  }}</strong>
                        </li>
                        <li class="d-flex justify-content-between mb-1">
                            <span>:{{ __('menu.Size') }}</span>
                            <strong>{{ optional($design->size)->name ?? '-' }}</strong>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span>:{{ __('menu.price') }}</span>
                            <strong class="text-primary">{{ number_format($design->total_price ?? 0, 2) }} {{ __('menu.SAR') }}</strong>
                        </li>
                    </ul>

                    <div class="mt-auto d-grid">
                        <a href="{{ route('admin.designs.show', $design->id) }}" class="btn btn-outline-primary btn-sm">
                            {{ __('menu.showing details') }}
                        </a>
                    </div>
                </div>

                {{-- تمت إزالة bg-white --}}
                <div class="card-footer text-muted small d-flex justify-content-between">
                    <span><i class="bi bi-clock"></i> {{ optional($design->created_at)->format('Y-m-d H:i') }}</span>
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
    <div class="alert alert-info d-flex align-items-center" role="alert">
        <i class="bi bi-info-circle-fill me-2"></i>
        <div>
            {{ __('menu.there is no  record match your search.') }}
            <a href="{{ route('admin.designs.index') }}" class="alert-link"> {{ __('menu.All') }}</a>
        </div>
    </div>
    @endif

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