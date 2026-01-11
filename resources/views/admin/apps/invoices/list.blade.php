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
        <h4 class="mb-0">Invoice List</h4>
    </div>

    <div class="row layout-top-spacing">
        <div class="col-12">
            <div class="widget-content widget-content-area br-6">

                {{-- Unified Filter Form --}}
                <form method="GET" id="filterForm" class="mb-3">
                    <div class="filter-bar">
                        
                        <div class="filter-item input-with-icon">
                             <span class="search-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            </span>
                            <input type="search" name="q" class="form-control filter-input" value="{{ request('q') }}" placeholder="Search Invoice #, Name...">
                        </div>

                        <div class="filter-item">
                            <select name="status" class="form-select filter-select">
                                <option value="">All Statuses</option>
                                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            </select>
                        </div>

                         <div class="filter-item">
                            <input type="text" name="date_from" class="form-control filter-input" value="{{ request('date_from') }}" placeholder="From Date" onfocus="(this.type='date')" onblur="(this.type='text')">
                        </div>

                         <div class="filter-item">
                            <input type="text" name="date_to" class="form-control filter-input" value="{{ request('date_to') }}" placeholder="To Date" onfocus="(this.type='date')" onblur="(this.type='text')">
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary filter-btn" type="submit">Filter</button>
                            <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary filter-btn">Reset</a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Invoice No.</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Issued Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoices as $invoice)
                                <tr data-aos="fade-up">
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
                                                    $avatarUrl = $invoice->customer->media?->getUrl() ?? Vite::asset('resources/images/profile-12.jpeg');
                                                @endphp
                                                <img alt="avatar" class="img-fluid rounded-circle" src="{{ $avatarUrl }}" style="width: 35px; height: 35px;">
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold text-dark">{{ $invoice->customer->profile?->name ?? 'Guest' }}</span>
                                                <small class="text-muted">{{ $invoice->customer->phone }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold">${{ number_format($invoice->total_amount, 2) }}</span>
                                    </td>

                                    <td>
                                        @if($invoice->status == 'paid')
                                            <span class="badge badge-light-success">Paid</span>
                                        @elseif($invoice->status == 'unpaid')
                                            <span class="badge badge-light-danger">Unpaid</span>
                                        @else
                                            <span class="badge badge-light-secondary">{{ ucfirst($invoice->status) }}</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="text-muted">{{ $invoice->issued_at->format('d M, Y') }}</span>
                                    </td>
                                    
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{ $invoice->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{ $invoice->id }}">
                                                <a class="dropdown-item" href="{{ route('admin.invoice.preview', $invoice->id) }}">
                                                    View Invoice
                                                </a>
                                            
                                                <form action="{{ route('admin.invoice.send', $invoice->order_id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-success">
                                                        Send WhatsApp
                                                    </button>
                                                </form>

                                                @php
                                                    $hash = md5($invoice->order->created_at . $invoice->order_id);
                                                @endphp
                                                <a class="dropdown-item" href="{{ route('admin.invoice.download.public', ['order' => $invoice->order_id, 'hash' => $hash]) }}" target="_blank">
                                                    Download PDF
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="text-muted">No invoices found matching your criteria.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2 px-3 pb-3">
                     <div class="small text-muted">
                        Showing {{ $invoices->firstItem() }} to {{ $invoices->lastItem() }} of {{ $invoices->total() }}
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
    AOS.init();
</script>
@endsection