@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{asset('plugins/src/table/datatable/datatables.css')}}">
@vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
@vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
@vite(['resources/scss/light/assets/pages/customer-list.scss'])
@vite(['resources/scss/dark/assets/pages/customer-list.scss'])

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<style>
    .option-img {
        width: 40px;
        height: 40px;
        border-radius: 6px;
        object-fit: cover;
        border: 1px solid #e0e6ed;
    }

</style>
@endsection

@section('content')
<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">

        <div class="d-flex justify-content-between align-items-center mb-3 mt-3">
            <h4 class="mb-0">{{ $title ?? __('menu.Design Options') }}</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.design-options.create') }}" class="btn btn-primary">{{ __('menu.Create New') }}</a>
            </div>
        </div>

        <div class="row layout-top-spacing">
            <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">

                <div class="widget-content widget-content-area br-8">
                    <form action="{{ route('admin.design-options.index') }}" method="GET" class="mb-0" id="filterForm">
                        <div class="filter-bar">
                            <div class="filter-item input-with-icon">
                                <span class="search-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </span>
                                <input type="text" name="search" class="form-control filter-input" placeholder="{{ __('menu.Search') }}" value="{{ request('search') }}">
                            </div>
                            <div class="filter-item">
                                <select name="type" class="form-select filter-select" onchange="this.form.submit()">
                                    <option value="">{{ __('menu.All Types') }}</option>
                                    @foreach($types as $type)
                                    <option value="{{ $type->value }}" {{ request('type') == $type->value ? 'selected' : '' }}>
                                        {{ $type->label() }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="filter-item" style="flex: 0 0 120px;">
                                <select name="per_page" id="perPageSelect" class="form-select filter-select">
                                    @foreach([10, 25, 50, 100] as $n)
                                    <option value="{{ $n }}" {{ request('per_page', 10) == $n ? 'selected' : '' }}>
                                        {{ $n }} {{ __('menu.results') }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-outline-primary filter-btn">{{ __('menu.Filter') }}</button>
                                <a href="{{ route('admin.design-options.index') }}" class="btn btn-outline-secondary filter-btn">{{ __('menu.Reset') }}</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table id="design-options-list" class="table table-hover mb-0" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('menu.Image') }}</th> <!-- عمود الصورة -->
                                    <th>{{ __('menu.Name (Arabic)') }}</th>
                                    <th>{{ __('menu.Name (English)') }}</th>
                                    <th>{{ __('menu.Type') }}</th>
                                    <th>{{ __('menu.Status') }}</th>
                                    <th class="text-center">{{ __('menu.Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($Options as $option)
                                <tr data-aos="fade-up" class="fade-in">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{-- نتحقق من وجود الميديا المرتبطة أولاً --}}
                                        @if($option->media)
                                        <img src="{{ $option->image_url }}" alt="img" class="option-img">
                                        @else
                                        {{-- عرض صورة افتراضية بدلاً من الشحطة '-' لتحسين المظهر --}}
                                        <img src="{{ asset('assets/img/no-image.png') }}" alt="no-img" class="option-img">
                                        @endif
                                    </td>
                                    <td><span class="fw-bold text-dark">{{ $option->getTranslation('name', 'ar') }}</span></td>
                                    <td>{{ $option->getTranslation('name', 'en') }}</td>
                                    <td>
                                        <span class="badge badge-light-info">{{ $option->type->label() }}</span>
                                    </td>
                                    <td>
                                        @if($option->is_active)
                                        <span class="badge badge-light-success">{{ __('menu.active') }}</span>
                                        @else
                                        <span class="badge badge-light-danger">{{ __('menu.inactive') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="action-btns">
                                            <a href="{{ route('admin.design-options.edit', $option->id) }}" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" data-placement="top" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2">
                                                    <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                </svg>
                                            </a>
                                            {{-- Add delete button/form here if needed --}}
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <span class="text-muted">{{ __('menu.No Design Options Found') }}</span>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2 px-3 pb-3">
                        <div class="small text-muted">
                            @if($Options->total() > 0)
                            @php
                            $from = ($Options->currentPage() - 1) * $Options->perPage() + 1;
                            $to = min($Options->currentPage() * $Options->perPage(), $Options->total());
                            @endphp
                            {{ __('menu.showing_results', [
                             'from' => $from,
                              'to' => $to,
                               'total' => $Options->total()
                               ]) }}</strong>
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
</div>

@endsection

@section('scripts')

<script type="module" src="{{ asset('plugins/src/global/vendors.min.js') }}"></script>
<script type="module" src="{{ asset('plugins/src/table/datatable/datatables.js') }}"></script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    window.laravelData = {
        success: @json(session('success'))
        , error: @json(session('error'))
    };

</script>
@vite(['resources/js/pages/customer-list.js'])
@endsection
