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
                                        
                                        {{-- Header Section: Wallet Summary --}}
                                        <div class="inv--head-section inv--detail-section">
                                            <div class="row">
                                                <div class="col-sm-6 col-12 mr-auto">
                                                    <div class="d-flex">
                                                        <h3 class="in-heading align-self-center">{{ __('menu.wallet_details') }}</h3>
                                                    </div>
                                                    <p class="inv-street-addr mt-3">{{ __('menu.customer') }}: {{ $customer->name }}</p>
                                                    <p class="inv-email-address">{{ $customer->email }}</p>
                                                    <p class="inv-email-address">{{ $customer->phone ?? __('menu.na') }}</p>
                                                </div>
                                                
                                                <div class="col-sm-6 text-sm-end">
                                                    <p class="inv-list-number mt-sm-3 pb-sm-2 mt-4">
                                                        <span class="inv-title">{{ __('menu.wallet_id') }} : </span> 
                                                        <span class="inv-number">#{{ $wallet->id }}</span>
                                                    </p>
                                                    <p class="inv-created-date mt-sm-5 mt-3">
                                                        <span class="inv-title">{{ __('menu.current_balance') }} : </span> 
                                                        <span class="inv-date" style="font-size: 1.5em; font-weight: bold;">
                                                            ${{ number_format($wallet->balance, 2) }}
                                                        </span>
                                                    </p>
                                                </div>                                                
                                            </div>
                                        </div>

                                        {{-- Transaction Table --}}
                                        <div class="inv--product-table-section">
                                            <h5 class="p-3">{{ __('menu.transaction_history') }}</h5>
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">{{ __('menu.date') }}</th>
                                                            <th scope="col">{{ __('menu.type') }}</th>
                                                            <th scope="col">{{ __('menu.method') }}</th>
                                                            <th scope="col">{{ __('menu.reference') }}</th>
                                                            <th class="text-end" scope="col">{{ __('menu.amount') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($transactions as $transaction)
                                                        <tr>
                                                            <td>{{ $transaction->created_at->format('d M Y, h:i A') }}</td>
                                                            <td>
                                                                {{-- FIX: Access ->value because type is an Enum object --}}
                                                                @if($transaction->type->value === 'deposit')
                                                                    <span class="badge badge-light-success">{{ __('menu.deposit') }}</span>
                                                                @elseif($transaction->type->value === 'withdraw')
                                                                    <span class="badge badge-light-danger">{{ __('menu.withdraw') }}</span>
                                                                @elseif($transaction->type->value === 'payment')
                                                                    <span class="badge badge-light-warning">{{ __('menu.payment') }}</span>
                                                                @else
                                                                    <span class="badge badge-light-info">{{ ucfirst($transaction->type->value) }}</span>
                                                                @endif
                                                            </td>
                                                            <td>{{ ucfirst($transaction->method) }}</td>
                                                            <td>{{ $transaction->meta['descriptions'] ?? ($transaction->meta['description'] ?? __('menu.na')) }}</td>
                                                            <td class="text-end">
                                                                {{-- FIX: Access ->value for comparison --}}
                                                                @if($transaction->type->value === 'deposit')
                                                                    <span class="text-success">+ ${{ number_format($transaction->amount, 2) }}</span>
                                                                @else
                                                                    <span class="text-danger">- ${{ number_format($transaction->amount, 2) }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @empty
                                                        <tr>
                                                            <td colspan="5" class="text-center">{{ __('menu.no_transactions') }}</td>
                                                        </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                            
                                            {{-- Pagination --}}
                                            <div class="p-3">
                                                {{ $transactions->links() }}
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3">
                    <div class="invoice-actions-btn">
                        <div class="invoice-action-btn">
                            <div class="row">
                                <div class="col-xl-12 col-md-3 col-sm-6">
                                    <a href="{{ route('admin.wallet.index') }}" class="btn btn-secondary btn-print action-print">
                                        {{ __('menu.back_to_list') }}
                                    </a>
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