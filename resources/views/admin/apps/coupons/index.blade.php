@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{asset('plugins/src/table/datatable/datatables.css')}}">
    @vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
    @vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
    @vite(['resources/scss/light/assets/pages/customer-list.scss'])
    @vite(['resources/scss/dark/assets/pages/customer-list.scss'])
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="layout-px-spacing">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('menu.coupons') }}</h4>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">{{ __('menu.add_new_coupon') }}</a>
    </div>

    <div class="row layout-top-spacing">
        <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
            <div class="widget-content widget-content-area br-8">

                {{-- Filter Bar (Unified UI) --}}
             <form method="GET" id="filterForm" class="mb-4">
    <div class="filter-bar d-flex align-items-center flex-wrap gap-2">
        {{-- Search --}}
        <div class="filter-item input-with-icon flex-grow-1" style="min-width: 200px;">
            <span class="search-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </span>
            <input type="text" name="q" class="form-control filter-input" value="{{ request('q') }}" placeholder="{{ __('menu.Search Code...') }}">
        </div>

        {{-- Type Filter --}}
        <div class="filter-item">
            <select name="type" class="form-select filter-select">
                <option value="">{{ __('menu.All Types') }}</option>
                <option value="percentage" {{ request('type') == 'percentage' ? 'selected' : '' }}>{{ __('menu.percentage') }} (%)</option>
                <option value="fixed" {{ request('type') == 'fixed' ? 'selected' : '' }}>{{ __('menu.fixed_amount') }}</option>
            </select>
        </div>

        {{-- Status Filter --}}
        <div class="filter-item">
            <select name="status" class="form-select filter-select">
                <option value="">{{ __('menu.All Status') }}</option>
                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>{{ __('menu.active') }}</option>
                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>{{ __('menu.inactive') }}</option>
            </select>
        </div>

        {{-- Per Page --}}
        <div class="filter-item" style="width: 100px;">
            <select name="perPage" class="form-select filter-select" onchange="this.form.submit()">
                @foreach([10, 25, 50] as $n)
                    <option value="{{ $n }}" {{ request('perPage') == $n ? 'selected' : '' }}>{{ $n }}</option>
                @endforeach
            </select>
        </div>

        {{-- Actions --}}
        <div class="d-flex gap-2 ms-auto">
            <button class="btn btn-outline-primary filter-btn" type="submit">{{ __('menu.Filter') }}</button>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary filter-btn">{{ __('menu.Reset') }}</a>
        </div>
    </div>
</form>

                <div class="table-responsive">
                    <table id="coupon-list" class="table table-hover mb-0" style="width:100%">
                        <thead>
                            <tr>
                                <th>{{ __('menu.code') }}</th>
                                <th>{{ __('menu.type') }}</th>
                                <th>{{ __('menu.value') }}</th>
                                <th>{{ __('menu.usage_limit') }}</th>
                                <th>{{ __('menu.status') }}</th>
                                <th>{{ __('menu.expires_at') }}</th>
                                <th class="text-center">{{ __('menu.Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($coupons as $coupon)
                            <tr class="fade-in" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                                <td>
                                    <span class="fw-bold text-primary">#{{ $coupon->code }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-light-secondary">{{ $coupon->type }}</span>
                                </td>
                                <td>
                                    {{ $coupon->value }} {{ $coupon->type == 'percentage' ? '%' : __('menu.AED') }}
                                </td>
                                <td>
                                    <span class="text-info">{{ $coupon->quantity }}</span> / {{ $coupon->limit > 0 ? $coupon->limit : __('menu.unlimited') }}
                                </td>
                                <td>
                                    @if($coupon->is_enabled)
                                        <span class="badge badge-light-success">{{ __('menu.active') }}</span>
                                    @else
                                        <span class="badge badge-light-danger">{{ __('menu.inactive') }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $coupon->expires_at ? $coupon->expires_at->format('Y-m-d') : __('menu.Never') }}
                                </td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{ $coupon->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                        </a>

                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{ $coupon->id }}">
                                            <a class="dropdown-item" href="{{ route('admin.coupons.edit', $coupon->id) }}">
                                                {{ __('menu.edit') }}
                                            </a>
                                            <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="dropdown-item text-danger confirm-delete">
                                                    {{ __('menu.Delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                 <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                     {{ $coupons->withQueryString()->links() }}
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
        AOS.init();
        if(typeof feather !== 'undefined') { feather.replace(); }

        const successMsg = @json(session('success'));
        if(successMsg) {
            Swal.fire({ icon: 'success', title: 'Success', text: successMsg });
        }
        document.querySelectorAll('.confirm-delete').forEach(button => {
            button.addEventListener('click', function() {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.closest('form').submit();
                    }
                });
            });
        });
    });
</script>
@endsection
