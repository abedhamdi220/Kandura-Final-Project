@extends('layouts.app')

@section('styles')
@vite(['resources/scss/light/assets/apps/invoice-preview.scss'])
@vite(['resources/scss/dark/assets/apps/invoice-preview.scss'])
@endsection

@section('content')
<div class="row invoice layout-top-spacing layout-spacing">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="doc-container">
            <div class="row">
                <div class="col-xl-9">
                    <div class="invoice-container">
                        <div class="invoice-inbox">
                            <div id="ct" class="">
                                <div class="invoice-00001">
                                    <div class="content-section">
                                        {{-- Header Section --}}
                                        <div class="inv--head-section inv--detail-section">
                                            <div class="row">
                                                <div class="col-sm-6 col-12 mr-auto">
                                                    <div class="d-flex">
                                                        <img class="company-logo" src="{{ Vite::asset('resources/images/cork-logo.png') }}" alt="company">
                                                        <h3 class="in-heading align-self-center">اسم شركتك</h3>
                                                    </div>
                                                    <p class="inv-street-addr mt-3">عنوان الشركة</p>
                                                    <p class="inv-email-address">support@company.com</p>
                                                </div>

                                                <div class="col-sm-6 text-sm-end">
                                                    <p class="inv-list-number mt-sm-3 pb-sm-2 mt-4"><span class="inv-title">Invoice : </span> <span class="inv-number">#{{$invoice->order->order_number ?? $invoice->order->id }}</span></p>
                                                    <p class="inv-created-date mt-sm-5 mt-3"><span class="inv-title">Date : </span> <span class="inv-date">{{ $invoice->order->created_at->format('d M Y') }}</span></p>
                                                    <p class="inv-due-date"><span class="inv-title">Status : </span> <span class="inv-date">{{ $invoice->order->payment_status }}</span></p>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Customer Details --}}
                                        <div class="inv--detail-section inv--customer-detail-section">
                                            <div class="row">
                                                <div class="col-xl-8 col-lg-7 col-md-6 col-sm-4 align-self-center">
                                                    <p class="inv-to">Invoice To</p>
                                                </div>

                                                <div class="col-xl-8 col-lg-7 col-md-6 col-sm-4">
                                                    {{-- محاولة جلب الاسم من البروفايل أو العميل --}}
                                                    <p class="inv-customer-name">{{ $invoice->order->customer->profile->name ?? 'Guest Customer' }}</p>

                                                    {{-- عرض العنوان إذا وجد --}}
                                                    @if($invoice->order->address)
                                                    <p class="inv-street-addr">
                                                        {{ $invoice->order->address->city }}, {{ $invoice->order->address->street }}
                                                    </p>
                                                    @endif

                                                    <p class="inv-email-address">{{ $invoice->order->customer->email ?? $invoice->order->customer->phone }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Items Table --}}
                                        <div class="inv--product-table-section">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead class="">
                                                        <tr>
                                                            <th scope="col">#</th>
                                                            <th scope="col">Design/Item</th>
                                                            <th class="text-end" scope="col">Qty</th>
                                                            <th class="text-end" scope="col">Unit Price</th>
                                                            <th class="text-end" scope="col">Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($invoice->order->items as $index => $item)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ $item->design->title ?? 'Design #' . $item->design_id }}</td>
                                                            <td class="text-end">{{ $item->quantity }}</td>
                                                            <td class="text-end">${{ number_format($item->unit_price, 2) }}</td>
                                                            <td class="text-end">${{ number_format($item->subtotal, 2) }}</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        {{-- Totals --}}
                                        <div class="inv--total-amounts">
                                            <div class="row mt-4">
                                                <div class="col-sm-5 col-12 order-sm-0 order-1">
                                                </div>
                                                <div class="col-sm-7 col-12 order-sm-1 order-0">
                                                    <div class="text-sm-end">
                                                        <div class="row">
                                                            <div class="col-sm-8 col-7">
                                                                <p class="">Designs Total :</p>
                                                            </div>
                                                            <div class="col-sm-4 col-5">
                                                                <p class="">${{ number_format($invoice->order->designs_total, 2) }}</p>
                                                            </div>

                                                            <div class="col-sm-8 col-7">
                                                                <p class="">Shipping :</p>
                                                            </div>
                                                            <div class="col-sm-4 col-5">
                                                                <p class="">${{ number_format($invoice->order->shipping_cost, 2) }}</p>
                                                            </div>

                                                            @if($invoice->order->discount_amount > 0)
                                                            <div class="col-sm-8 col-7">
                                                                <p class="discount-rate">Discount :</p>
                                                            </div>
                                                            <div class="col-sm-4 col-5">
                                                                <p class="">-${{ number_format($invoice->order->discount_amount, 2) }}</p>
                                                            </div>
                                                            @endif

                                                            @if($invoice->order->tax > 0)
                                                            <div class="col-sm-8 col-7">
                                                                <p class="">Tax :</p>
                                                            </div>
                                                            <div class="col-sm-4 col-5">
                                                                <p class="">${{ number_format($invoice->order->tax, 2) }}</p>
                                                            </div>
                                                            @endif

                                                            <div class="col-sm-8 col-7 grand-total-title mt-3">
                                                                <h4 class="">Grand Total : </h4>
                                                            </div>
                                                            <div class="col-sm-4 col-5 grand-total-amount mt-3">
                                                                <h4 class="">${{ number_format($invoice->order->grand_total, 2) }}</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="inv--note">
                                            <div class="row mt-4">
                                                <div class="col-sm-12 col-12 order-sm-0 order-1">
                                                    <p>Note: {{$invoice->order->note ?? 'Thank you for your business.' }}</p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="col-xl-3">
                    <div class="invoice-actions-btn">
                        <div class="invoice-action-btn">
                            <div class="row">
                                <div class="col-xl-12 col-md-3 col-sm-6">
                                    {{-- زر إرسال الفاتورة --}}
                                    <form action="{{ route('admin.invoice.send', $invoice->order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-send w-100">Send Invoice via Email</button>
                                    </form>
                                </div>
                                <div class="col-xl-12 col-md-3 col-sm-6 mt-2">
                                    <button class="btn btn-secondary btn-print action-print w-100" onclick="window.print()">Print</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
