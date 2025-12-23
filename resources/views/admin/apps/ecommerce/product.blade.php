@extends('layouts.app')

@section('content')

<div class="row layout-top-spacing">

    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="fw-bold">Order #{{ $order->id }}</h3>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg> {{ __('menu.Back To Index') }}
            </a>
        </div>
    </div>
>
    <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-8">
            <h5 class="mb-4">{{ __('menu.Order Items') }}</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-4">
                    <thead>
                        <tr>
                            <th>{{ __('menu.Design') }}</th>
                            <th>{{ __('menu.Size') }}</th>
                            <th>{{ __('menu.Unit Price') }}</th>
                            <th>{{ __('menu.AED') }}</th>
                            <th class="text-end">{{ __('menu.Total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $item->design->media->first()?->getUrl() ?? asset('assets/img/placeholder.jpg') }}" alt="img" width="50" height="50" class="rounded me-2" style="object-fit: cover;">
                                    <div>
                                        <span class="d-block fw-bold">{{ $item->design->name['ar'] ?? $item->design->name['en'] ?? $item->design->name }}</span>
                                        @if($item->selectedOptions->count() > 0)
                                        <small class="text-muted">
                                            {{ $item->selectedOptions->pluck('name')->join(', ') }}
                                        </small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->size->name ?? '-' }}</td>
                            <td>{{ number_format($item->unit_price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end mt-4">
                <div class="col-md-5">
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ __('menu.Subtotal') }}:</span>
                        <span class="fw-bold">{{ number_format($order->designs_total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ __('menu.Shipping') }}:</span>
                        <span>{{ number_format($order->shipping_cost, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ __('menu.Tax') }}:</span>
                        <span>{{ number_format($order->tax, 2) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="h5">{{ __('menu.Grand Total') }}:</span>
                        <span class="h5 text-primary">{{ number_format($order->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- قسم التقييمات الجديد --}}
        <div class="widget-content widget-content-area br-8 mt-4">
            <h5 class="mb-4">
                {{ __('menu.Order Reviews') }}
                @if($order->reviews->count() > 0)
                    <span class="badge badge-light-primary ms-2">{{ $order->reviews->count() }}</span>
                @endif
            </h5>
            
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('menu.Customer') }}</th>
                            <th>{{ __('menu.Rating') }}</th>
                            <th>{{ __('menu.Comment') }}</th>
                            <th>{{ __('menu.Date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->reviews as $review)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-bold">{{ $review->customer->name ?? $review->customer->profile->name ?? __('menu.Unknown') }}</span>
                                </div>
                            </td>
                            <td style="min-width: 120px;">
                                <div class="text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="bi bi-star-fill"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                    <span class="text-muted small ms-1">({{ $review->rating }})</span>
                                </div>
                            </td>
                            <td>{{ $review->comment }}</td>
                            <td>{{ $review->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-3">
                                <span class="text-muted">{{ __('menu.No reviews found for this order') }}</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        {{-- نهاية قسم التقييمات --}}

    </div>

    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-8 mb-4">
            <h5 class="mb-3">{{ __('menu.Customer Details') }}</h5>
            <div class="customer-info">
                <p class="mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user text-primary me-2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span class="fw-bold">{{ $order->customer->profile->name ?? 'N/A' }}</span>
                </p>
                <p class="mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-phone text-primary me-2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    {{ $order->customer->phone }}
                </p>
                <p class="mb-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-map-pin text-primary me-2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    {{ $order->address_id ?? 'No Address info' }}
                </p>
            </div>
        </div>
        <div class="widget-content widget-content-area br-8">
            <h5 class="mb-3">{{ __('menu.Update Status') }}</h5>

            @if(session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">{{ __('menu.Order Status') }}</label>
                    <select name="status" class="form-select">
                        @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('menu.Note') }} <small class="text-muted">(Optional)</small></label>
                    <textarea name="note" class="form-control" rows="3">{{ $order->note }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">{{ __('menu.Update Status') }}</button>
            </form>
        </div>

    </div>
</div>

@endsection