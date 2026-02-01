@extends('layouts.app')

@section('styles')
@vite(['resources/scss/light/assets/apps/invoice-list.scss'])
@vite(['resources/scss/dark/assets/apps/invoice-list.scss'])

@vite(['resources/scss/light/assets/pages/customer-list.scss'])
@vite(['resources/scss/dark/assets/pages/customer-list.scss'])

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
@endsection

@section('content')
<div class="layout-px-spacing">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('menu.addresses') }}</h4>
    </div>

    <div class="row layout-top-spacing">
        <div class="col-12">
            <div class="widget-content widget-content-area br-6">

                {{-- شريط الفلترة الموحد --}}
                <form method="GET" action="{{ request()->url() }}" class="mb-3">
                    <div class="filter-bar d-flex gap-2 flex-wrap">
                        <div class="flex-grow-1">
                            <input type="text" name="q" class="form-control" placeholder="{{ __('menu.Search Customers or Address...') }}" value="{{ request('q') }}">
                        </div>

                        <div>
                            <select name="city" class="form-select" onchange="this.form.submit()">
                                <option value="">{{ __('menu.All Cities') }}</option>
                                @foreach($cities as $city)
                                <option value="{{ $city->id }}" {{ ($filters['city'] ?? '') == $city->id ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">{{ __('menu.Filter') }}</button>
                        <a href="{{ request()->url() }}" class="btn btn-secondary">{{ __('menu.Reset') }}</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('menu.Customer') }}</th>
                                <th>{{ __('menu.City') }}</th>
                                <th>{{ __('menu.Street Address') }}</th>
                                <th>{{ __('menu.Phone') }}</th>
                                <th>{{ __('menu.Is_Default') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($addresses as $address)
                            @php
                                $customer = $address->customer;
                                $profile = $customer?->profile;
                                // استخدام avatar_url المعرف في الموديل
                                $imgSrc = $profile ? $profile->avatar_url : "[https://ui-avatars.com/api/?name=User](https://ui-avatars.com/api/?name=User)";
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="usr-img-frame me-2">
                                            <img src="{{ $imgSrc }}" width="40" class="rounded-circle" alt="avatar">
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold">{{ $profile->name ?? 'N/A' }}</span>
                                            <small class="text-muted">ID: #{{ $customer->id ?? '0' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge badge-light-info">{{ $address->city->name ?? 'N/A' }}</span></td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;" title="{{ $address->street }}">
                                        {{ $address->street }}
                                    </div>
                                    <small class="text-muted">{{ $address->details }}</small>
                                </td>
                                <td>{{ $customer->phone ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge {{ $address->is_default ? 'badge-light-success' : 'badge-light-secondary' }}">
                                        {{ $address->is_default ? __('menu.Default') : __('menu.secondary') }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center">{{ __('menu.No addresses found.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- الترقيم --}}
                <div class="p-3">
                    {{ $addresses->appends(request()->query())->links() }}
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
