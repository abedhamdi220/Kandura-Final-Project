@extends('layouts.app')

@section('styles')
    @vite(['resources/scss/light/assets/apps/invoice-list.scss'])
    @vite(['resources/scss/dark/assets/apps/invoice-list.scss'])

    {{-- إضافة ملفات الـ Customer List لتوحيد التصميم --}}
    @vite(['resources/scss/light/assets/pages/customer-list.scss'])
    @vite(['resources/scss/dark/assets/pages/customer-list.scss'])

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="layout-px-spacing">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('menu.Customer Wallet') }}</h4>
    </div>

    <div class="row layout-top-spacing">
        <div class="col-12">
            <div class="widget-content widget-content-area br-6">

                {{-- شريط الفلترة الموحد --}}
                <form method="GET" id="filterForm" class="mb-3">
                    <div class="filter-bar">
                        <div class="filter-item input-with-icon">
                            <span class="search-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            </span>
                            <input type="text" name="search" class="form-control filter-input" placeholder="{{ __('menu.Search Customer...') }}" value="{{ request('search') }}">
                        </div>

                        <div class="filter-item" style="flex: 0 0 120px;">
                            <select name="perPage" id="perPageSelect" class="form-select filter-select">
                                @foreach([7, 10, 20, 50, 100] as $n)
                                <option value="{{ $n }}" {{ (int)request('perPage', 10) === $n ? 'selected' : '' }}>
                                    {{ $n }} {{ __('menu.results') }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary filter-btn">{{ __('menu.Filter') }}</button>
                            <a href="{{ route('admin.wallet.index') }}" class="btn btn-outline-secondary filter-btn">{{ __('menu.Reset') }}</a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('menu.ID') }}</th>
                                <th>{{ __('menu.Customer') }}</th>
                                <th>{{ __('menu.phone') }}</th>
                                <th>{{ __('menu.Balance') }}</th>
                                <th class="text-center">{{ __('menu.Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                            <tr data-aos="fade-up" class="fade-in">
                                <td><span class="text-muted">#{{ $customer->id }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="usr-img-frame me-2 rounded-circle">
                                            @php
                                            $avatarUrl = $customer->media?->getUrl() ?? Vite::asset('resources/images/profile-12.jpeg');
                                            @endphp
                                            <img alt="avatar" class="img-fluid rounded-circle" src="{{ $avatarUrl }}">
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-dark">{{ $customer->profile?->name ?? __('menu.Unknown') }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="text-muted">{{ $customer->phone }}</span></td>
                                <td>
                                    @php $balance = $customer->wallet->balance ?? 0; @endphp
                                    <span class="{{ $balance >= 0 ? 'badge-light-success' : 'badge-light-danger' }} fw-bold">
                                        ${{ number_format($balance, 2) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    {{-- توحيد زر الإجراءات (Dropdown Icon) --}}
                                    <div class="dropdown">
                                        <a class="dropdown-toggle btn btn-sm btn-outline-secondary" href="#" role="button" id="dropdownMenuLink{{ $customer->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                                                <circle cx="12" cy="12" r="1"></circle>
                                                <circle cx="19" cy="12" r="1"></circle>
                                                <circle cx="5" cy="12" r="1"></circle>
                                            </svg>
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink{{ $customer->id }}">
                                            <li>
                                                <a href="{{ route('admin.wallet.show', $customer->id) }}" class="dropdown-item">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-clock me-2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                                    {{ __('menu.History') }}
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a href="javascript:void(0);" class="dropdown-item text-success" data-bs-toggle="modal" data-bs-target="#depositModal{{$customer->id}}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus-circle me-2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                                                    {{ __('menu.Deposit') }}
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript:void(0);" class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#withdrawModal{{$customer->id}}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus-circle me-2"><circle cx="12" cy="12" r="10"></circle><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                                                    {{ __('menu.Withdraw') }}
                                                </a>
                                            </li>
                                        </ul>
                                    </div>

                                    {{-- Modals remain unchanged --}}
                                    <div class="modal fade" id="depositModal{{$customer->id}}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form action="{{ route('admin.wallet.deposit') }}" method="POST" class="modal-content">
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title">{{ __('Deposit to') }} {{ $customer->name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-start">
                                                    <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ __('Amount') }}</label>
                                                        <input type="number" step="0.01" name="amount" class="form-control" required placeholder="0.00">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ __('Description') }}</label>
                                                        <input type="text" name="description" class="form-control" placeholder="Optional">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-success">{{ __('Confirm') }}</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="withdrawModal{{$customer->id}}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form action="{{ route('admin.wallet.withdraw') }}" method="POST" class="modal-content">
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title">{{ __('Withdraw from') }} {{ $customer->name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-start">
                                                    <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                                    <div class="alert alert-light-info mb-3">{{ __('Current Balance') }}: ${{ number_format($customer->wallet->balance ?? 0, 2) }}</div>
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ __('Amount') }}</label>
                                                        <input type="number" step="0.01" name="amount" class="form-control" required placeholder="0.00">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-danger">{{ __('Confirm') }}</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">{{ __('menu.No data available') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Unified Pagination Info --}}
                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2 px-3 pb-3">
                    <div class="small text-muted">
                        @if($customers->total() > 0)
                        @php
                        $from = ($customers->currentPage() - 1) * $customers->perPage() + 1;
                        $to = min($customers->currentPage() * $customers->perPage(), $customers->total());
                        @endphp
                        {{ __('menu.Showing') }} <strong>{{ $from }}</strong> {{ __('menu.to') }} <strong>{{ $to }}</strong> {{ __('menu.of') }} <strong>{{ $customers->total() }}</strong>
                        @endif
                    </div>

                    <div>
                        {{ $customers->withQueryString()->links('pagination::bootstrap-5') }}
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
        success: @json(session('success')),
        error: @json(session('error'))
    };
</script>

@vite(['resources/js/pages/customer-list.js'])
@endsection