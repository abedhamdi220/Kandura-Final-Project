@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{asset('plugins/src/table/datatable/datatables.css')}}">
    @vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
    @vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @vite(['resources/scss/light/assets/pages/customer-list.scss'])
    @vite(['resources/scss/dark/assets/pages/customer-list.scss'])
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

@endsection

@section('content')
<div class="row layout-top-spacing">
    <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-8">
            <div class="d-flex justify-content-between align-items-center p-3">
                 <h4 class="mb-0">{{ __('menu.Coupons') }}</h4>
                <a href="{{ route('coupons.create') }}" class="btn btn-primary">{{ __('menu.Add New Coupon') }}</a>
            </div>

            <div class="table-responsive">
                <table id="coupon-list" class="table table-hover mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th>{{ __('menu.Code') }}</th>
                            <th>{{ __('menu.Type') }}</th>
                            <th>{{ __('menu.Value') }}</th>
                            <th>{{ __('menu.Limit / Used') }}</th>
                            <th>{{ __('menu.Status') }}</th>
                            <th>{{ __('menu.Expires At') }}</th>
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
                                <span class="badge badge-light-secondary">{{ ucfirst($coupon->type) }}</span>
                            </td>
                            <td>
                                {{ $coupon->value }}
                                @if($coupon->type == 'percentage')
                                    %
                                @else
                                    SAR
                                @endif
                            </td>
                            <td>
                                {{ $coupon->used_count }} / {{ $coupon->usage_limit ?? 'Unlimited' }}
                            </td>
                            <td>
                                @if($coupon->status == 'active')
                                    <span class="badge badge-light-success">{{ __('menu.Active') }}</span>
                                @else
                                    <span class="badge badge-light-danger">{{ __('menu.Inactive') }}</span>
                                @endif
                            </td>
                            <td>
                                @if($coupon->expires_at)
                                    {{ \Carbon\Carbon::parse($coupon->expires_at)->format('Y-m-d') }}
                                @else
                                    {{ __('menu.Never') }}
                                @endif
                            </td>
                            <td class="text-center">
                                {{-- توحيد زر الإجراءات (Dropdown Icon) بدلاً من الأزرار المتناثرة --}}
                                <div class="dropdown">
                                    <a class="dropdown-toggle btn btn-sm btn-outline-secondary" href="#" role="button" id="dropdownMenuLink{{ $coupon->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                                            <circle cx="12" cy="12" r="1"></circle>
                                            <circle cx="19" cy="12" r="1"></circle>
                                            <circle cx="5" cy="12" r="1"></circle>
                                        </svg>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{ $coupon->id }}">
                                        <a class="dropdown-item" href="{{ route('coupons.edit', $coupon->id) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit me-2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                            {{ __('menu.Edit') }}
                                        </a>
                                        
                                        <form action="{{ route('coupons.destroy', $coupon->id) }}" method="POST" class="delete-form d-inline-block w-100">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger delete-item">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 me-2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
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