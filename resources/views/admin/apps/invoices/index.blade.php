@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('plugins/src/table/datatable/datatables.css') }}">
    @vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
    @vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
    @vite(['resources/scss/light/assets/apps/invoice-list.scss'])
    @vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
    @vite(['resources/scss/light/assets/pages/customer-list.scss'])
    @vite(['resources/scss/dark/assets/pages/customer-list.scss'])
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
@endsection

@section('content')
<div class="layout-px-spacing">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('menu.Invoice List') }}</h4>
        {{-- زر إضافة إن وجد --}}
    </div>

    <div class="row layout-top-spacing">
        <div class="col-12">
            <div class="widget-content widget-content-area br-8">

                {{-- Unified Filter Form --}}
                <form method="GET" id="filterForm" class="mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2 filter-bar">

                        {{-- Search Input --}}
                        <div class="filter-item input-with-icon flex-grow-1" style="min-width: 220px;">
                             <span class="search-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            </span>
                            <input type="search" name="q" class="form-control filter-input" value="{{ request('q') }}" placeholder="{{ __('menu.Search Invoice #, Name...') }}">
                        </div>

                        {{-- Status Filter --}}
                        <div class="filter-item">
                            <select name="status" class="form-select filter-select" onchange="this.form.submit()">
                                <option value="">{{ __('menu.All Status') }}</option>
                                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>{{ __('menu.paid') }}</option>
                                <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>{{ __('menu.unpaid') }}</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('menu.pending') }}</option>
                            </select>
                        </div>

                        {{-- Date From --}}
                         <div class="filter-item">
                            <input type="text" name="date_from" class="form-control filter-input flatpickr" value="{{ request('date_from') }}" placeholder="{{ __('menu.From Date') }}" onfocus="(this.type='date')" onblur="(this.type='text')">
                        </div>

                        {{-- Date To --}}
                         <div class="filter-item">
                            <input type="text" name="date_to" class="form-control filter-input flatpickr" value="{{ request('date_to') }}" placeholder="{{ __('menu.To Date') }}" onfocus="(this.type='date')" onblur="(this.type='text')">
                        </div>

                        {{-- Per Page (Added for Consistency) --}}
                        <div class="filter-item">
                            <select name="perPage" class="form-select filter-select" onchange="this.form.submit()">
                                @foreach([10, 25, 50, 100] as $n)
                                    <option value="{{ $n }}" {{ request('perPage') == $n ? 'selected' : '' }}>{{ $n }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary filter-btn" type="submit">{{ __('menu.Filter') }}</button>
                            <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary filter-btn">{{ __('menu.Reset') }}</a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('menu.Invoice No.') }}</th>
                                <th>{{ __('menu.Customer') }}</th>
                                <th>{{ __('menu.Amount') }}</th>
                                <th>{{ __('menu.Status') }}</th>
                                <th>{{ __('menu.Issued Date') }}</th>
                                <th class="text-center">{{ __('menu.Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoices as $invoice)
                                <tr class="fade-in" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                                    <td>{{ $loop->iteration + ($invoices->currentPage() - 1) * $invoices->perPage() }}</td>
                                    <td>
                                        <a href="{{ route('admin.invoice.preview', $invoice->id) }}" class="fw-bold text-primary">
                                            {{ $invoice->invoice_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="usr-img-frame me-2 rounded-circle">
                                                @php
                                                    // استخدام منطق الصور الموحد (مع التحقق من وجود الميديا)
                                                    $avatarUrl = $invoice->customer->profile->avatar_url ?? Vite::asset('resources/images/profile-12.jpeg');
                                                @endphp
                                                <img alt="avatar" class="img-fluid rounded-circle" src="{{ $avatarUrl }}" style="width: 35px; height: 35px; object-fit: cover;">
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold text-dark">{{ $invoice->customer->profile->name ?? __('menu.Guest') }}</span>
                                                <small class="text-muted">{{ $invoice->customer->phone }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ __('menu.AED') }} {{ number_format($invoice->total_amount, 2) }}</span>
                                    </td>

                                    <td>
                                        @if($invoice->status == 'paid')
                                            <span class="badge badge-light-success">{{ __('menu.paid') }}</span>
                                        @elseif($invoice->status == 'unpaid')
                                            <span class="badge badge-light-danger">{{ __('menu.unpaid') }}</span>
                                        @else
                                            <span class="badge badge-light-secondary">{{ ucfirst($invoice->status) }}</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="text-muted">{{ $invoice->issued_at ? $invoice->issued_at->format('d M, Y') : $invoice->created_at->format('d M, Y') }}</span>
                                    </td>

                                    <td class="text-center">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{ $invoice->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{ $invoice->id }}">
                                                <a class="dropdown-item" href="{{ route('admin.invoice.preview', $invoice->id) }}">
                                                    {{ __('menu.View Invoice') }}
                                                </a>

                                                <form action="{{ route('admin.invoice.send', $invoice->order_id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    {{-- <button type="submit" class="dropdown-item text-success">
                                                        {{ __('menu.Send WhatsApp') }}
                                                    </button> --}}
                                                </form>

                                                @php
                                                    $hash = md5($invoice->order->created_at . $invoice->order_id);
                                                @endphp
                                                <a class="dropdown-item" href="{{ route('admin.invoice.download.public', ['order' => $invoice->order_id, 'hash' => $hash]) }}" target="_blank">
                                                    {{ __('menu.Download PDF') }}
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="text-muted">{{ __('menu.No invoices found matching your criteria.') }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2 px-3 pb-3">
                     <div class="small text-muted">
                        @if($invoices->total() > 0)
                            {{ __('menu.Showing') }} {{ $invoices->firstItem() }} {{ __('menu.to') }} {{ $invoices->lastItem() }} {{ __('menu.of') }} {{ $invoices->total() }}
                        @endif
                    </div>
                    <div>
                        {{ $invoices->withQueryString()->links('pagination::bootstrap-5') }}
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
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // تهيئة الأنيميشن
        AOS.init();

        // منطق البحث التلقائي (Debounce) مثل صفحة المحفظة
        const searchInput = document.querySelector('input[name="q"]');
        if (searchInput) {
            let timer;
            searchInput.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    // إعادة الصفحة إلى 1 عند البحث الجديد
                    const url = new URL(window.location.href);
                    url.searchParams.delete('page');

                    document.getElementById('filterForm').submit();
                }, 700);
            });
        }
    });
</script>
@endsection
