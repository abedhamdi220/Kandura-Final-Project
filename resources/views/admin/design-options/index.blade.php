@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{asset('plugins/src/table/datatable/datatables.css')}}">
@vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
@vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])

{{-- إضافة ملفات التوحيد (Styles) --}}
@vite(['resources/scss/light/assets/pages/customer-list.scss'])
@vite(['resources/scss/dark/assets/pages/customer-list.scss'])

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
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

                    {{-- شريط الفلترة الموحد (Unified Filter Bar) --}}
                    <form action="{{ route('admin.design-options.index') }}" method="GET" class="mb-0" id="filterForm">
                        <div class="filter-bar">

                            {{-- البحث --}}
                            <div class="filter-item input-with-icon">
                                <span class="search-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </span>
                                <input type="text" name="search" class="form-control filter-input" placeholder="{{ __('menu.Search') }}" value="{{ request('search') }}">
                            </div>

                            {{-- فلتر النوع --}}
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

                            {{-- عدد النتائج في الصفحة --}}
                            <div class="filter-item" style="flex: 0 0 120px;">
                                <select name="per_page" id="perPageSelect" class="form-select filter-select">
                                    @foreach([10, 25, 50, 100] as $n)
                                    <option value="{{ $n }}" {{ request('per_page', 10) == $n ? 'selected' : '' }}>
                                        {{ $n }} {{ __('menu.results') }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- أزرار الفلترة وإعادة التعيين --}}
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
                                    <th>{{ __('menu.Name (Arabic)') }}</th>
                                    <th>{{ __('menu.Name (English)') }}</th>
                                    <th>{{ __('menu.Type') }}</th>
                                    <th>{{ __('menu.Price Adj.') }}</th>
                                    <th>{{ __('menu.Status') }}</th>
                                    <th class="text-center">{{ __('menu.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($Options as $option)
                                <tr data-aos="fade-up" class="fade-in">
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="fw-bold text-dark">{{ $option->getTranslation('name', 'ar') }}</span></td>
                                    <td>{{ $option->getTranslation('name', 'en') }}</td>
                                    <td>
                                        <span class="badge badge-light-info">{{ $option->type->label() }}</span>
                                    </td>
                                    <td>{{ $option->price_adjustment }}</td>
                                    <td>
                                        @if($option->is_active)
                                        <span class="badge badge-light-success">{{ __('menu.active') }}</span>
                                        @else
                                        <span class="badge badge-light-danger">{{ __('menu.inactive') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{-- تم تحديث زر الإجراءات --}}
                                        <div class="dropdown">
                                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{ $option->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                                                    <circle cx="12" cy="12" r="1"></circle>
                                                    <circle cx="19" cy="12" r="1"></circle>
                                                    <circle cx="5" cy="12" r="1"></circle>
                                                </svg>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{ $option->id }}">
                                                <a class="dropdown-item" href="{{ route('admin.design-options.edit', $option->id) }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit me-2">
                                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                    </svg>
                                                    {{ __('menu.edit') }}
                                                </a>
                                                <form action="{{ route('admin.design-options.destroy', $option->id) }}" method="POST" class="d-inline-block w-100 delete-item">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 me-2">
                                                            <polyline points="3 6 5 6 21 6"></polyline>
                                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                            <line x1="10" y1="11" x2="10" y2="17"></line>
                                                            <line x1="14" y1="11" x2="14" y2="17"></line>
                                                        </svg>
                                                        {{ __('menu.Delete') }}
                                                    </button>
                                                </form>
                                            </div>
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

                    {{-- Unified Pagination Info --}}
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
{{-- تحميل مكتبات التوحيد AOS و SweetAlert2 --}}
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- تمرير بيانات الجلسة لكود JavaScript الخارجي --}}
<script>
    window.laravelData = {
        success: @json(session('success'))
        , error: @json(session('error'))
    };

</script>

{{-- استدعاء ملف الـ JS الموحد --}}
@vite(['resources/js/pages/customer-list.js'])
@endsection
