@extends('layouts.app')

@section('styles')
@vite(['resources/scss/assets/custom/order-details.scss'])
@endsection

@section('content')

<div class="row layout-top-spacing">

    <div class="col-12 mb-4 d-print-none">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h3 class="fw-bold mb-0">Order <span class="text-primary">#{{ $order->id }}</span></h3>
                <span class="text-muted small">
                    <i class="bi bi-clock me-1"></i> {{ $order->created_at->format('Y-m-d h:i A') }}
                </span>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
                    <i data-feather="arrow-left" class="me-1"></i>
                    {{ __('menu.Back To Index') }}
                </a>
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> {{ __('menu.Print') }}
                </button>
            </div>
        </div>
    </div>

    {{-- Header for Print Only --}}
    <div class="d-none d-print-block mb-4 text-center">
        <h2>Order Invoice #{{ $order->id }}</h2>
        <p>{{ config('app.name') }} - {{ date('Y-m-d') }}</p>
    </div>

    <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 layout-spacing">

        <div class="widget-content widget-content-area br-8 p-4 mb-4">
            <h5 class="fw-bold mb-4 d-flex align-items-center">
                <i class="bi bi-basket me-2 text-primary"></i> {{ __('menu.Order Items') }}
            </h5>

            <div class="table-responsive">
                <table class="table table-modern table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="45%">{{ __('menu.Design') }}</th>
                            <th class="text-center">{{ __('menu.Size') }}</th>
                            <th class="text-center">{{ __('menu.Unit Price') }}</th>
                            <th class="text-center">{{ __('menu.AED') }}</th>
                            <th class="text-end">{{ __('menu.Total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        {{-- Placeholder if image fails --}}
                                        <img src="{{ $item->design->media->first()?->getUrl() ?? asset('assets/img/placeholder.jpg') }}"
                                             alt="img"
                                             width="60" height="60"
                                             class="rounded shadow-sm"
                                             style="object-fit: cover;"
                                             onerror="this.src='{{ asset('assets/img/placeholder.jpg') }}'">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1 fw-bold">{{ $item->design->name['ar'] ?? $item->design->name['en'] ?? $item->design->name }}</h6>
                                        @if($item->selectedOptions->count() > 0)
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($item->selectedOptions as $option)
                                                <span class="badge badge-light-secondary">{{ $option->name }}</span>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="text-center"><span class="badge badge-light-info">{{ $item->size->name ?? '-' }}</span></td>
                            <td class="text-center">{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-center fw-bold">{{ $item->quantity }}</td>
                            <td class="text-end fw-bold">{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end mt-4">
                <div class="col-md-6 col-lg-5">
                    <div class="order-summary-box">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ __('menu.Subtotal') }}:</span>
                            <span class="fw-bold">{{ number_format($order->designs_total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ __('menu.Shipping') }}:</span>
                            <span>{{ number_format($order->shipping_cost, 2) }}</span>
                        </div>
                         @if($order->discount_amount > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>{{ __('menu.Discount') }}:</span>
                            <span>- {{ number_format($order->discount_amount, 2) }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <span class="text-muted">{{ __('menu.Tax') }}:</span>
                            <span>{{ number_format($order->tax ?? 0, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h6 mb-0 fw-bold">{{ __('menu.Grand Total') }}:</span>
                            <span class="h4 mb-0 text-primary fw-bold">{{ number_format($order->grand_total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

       @if($order->reviews && $order->reviews->isNotEmpty())
        <div class="widget-content widget-content-area br-8 p-4 d-print-none">
            <h5 class="fw-bold mb-4 d-flex align-items-center">
                <i class="bi bi-star me-2 text-warning"></i> {{ __('menu.Order Reviews') }}
            </h5>

            <div class="row">
                @foreach($order->reviews as $review)
                <div class="col-12 mb-3">
                    <div class="p-3 border rounded">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="fw-bold">{{ $review->customer->name ?? $review->customer->profile->name ?? __('menu.Unknown') }}</h6>
                                <p class="mb-1 text-muted">{{ $review->comment }}</p>
                            </div>
                            <div class="text-warning text-nowrap">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1 text-end">{{ $review->created_at->format('Y-m-d') }}</small>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>


    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 layout-spacing">

        <div class="widget-content widget-content-area br-8 mb-4 p-4">
            <h6 class="info-group-title">{{ __('menu.Customer Details') }}</h6>

            <div class="text-center mb-3">
                {{-- Updated Avatar Logic --}}
                <div class="avatar avatar-xl mb-2 mx-auto" style="width: 80px; height: 80px;">
                    <img src="{{ $order->customer->profile->avatar_url }}"
                         alt="avatar"
                         class="rounded-circle"
                         style="width: 100%; height: 100%; object-fit: cover; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                </div>
                <h6 class="fw-bold">{{ $order->customer->profile->name ?? 'N/A' }}</h6>
            </div>

            <div class="customer-detail-row">
                <div class="icon-wrapper me-3 text-center" style="width: 30px;">
                    <i class="bi bi-phone text-primary fs-5"></i>
                </div>
                <div>
                    <small class="text-muted d-block">{{ __('menu.phone') }}</small>
                    <span class="fw-bold">{{ $order->customer->phone }}</span>
                </div>
            </div>

            <div class="customer-detail-row">
                <div class="icon-wrapper me-3 text-center" style="width: 30px;">
                    <i class="bi bi-geo-alt text-primary fs-5"></i>
                </div>
                <div>
                    <small class="text-muted d-block">{{ __('menu.address') }}</small>
                    <span>{{ $order->address_id ?? 'No Address info' }}</span>
                </div>
            </div>
        </div>

        <div class="widget-content widget-content-area br-8 p-4 d-print-none">
            <h6 class="info-group-title mb-3">{{ __('menu.Update Status') }}</h6>

            @if(session('success'))
            <div class="alert alert-light-success alert-dismissible fade show border-0 mb-4" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <strong>Success!</strong> {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">{{ __('menu.Order Status') }}</label>
                    <select name="status" class="form-select form-select-lg">
                        @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Note/Comment field removed as requested --}}

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check2-circle me-1"></i> {{ __('menu.Update Status') }}
                </button>
            </form>
        </div>

    </div>
</div>

@endsection
