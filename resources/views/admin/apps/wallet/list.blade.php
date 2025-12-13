@extends('layouts.app')

@section('styles')
    {{-- Custom styles for professional-looking action buttons (now mostly relying on Bootstrap dropdown styles) --}}
    <style>
        /* Ensuring the icons inside dropdown items look good */
        .dropdown-item svg {
            width: 16px;
            height: 16px;
            margin-right: 8px;
            vertical-align: middle;
        }

        /* Basic styling for the dropdown toggle button */
        .dropdown-toggle-action {
            padding: 6px 12px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .dropdown-toggle-action:hover {
             transform: translateY(-1px);
             box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
    </style>
@endsection

@section('content')
<div class="row" id="cancel-row">
    <div class="col-xl-12 col-lg-12 col-sm-12 layout-top-spacing layout-spacing">
        
        {{-- Display Success/Error Messages --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="widget-content widget-content-area br-8">
            <h4 class="mb-4">Customer Wallet Management</h4>
            <div class="table-responsive">
                {{-- Removed Datatables ID to use standard table and server-side pagination --}}
                <table class="table dt-table-hover" style="width:100%">
                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Current Balance</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        <tr>
                            <td>#{{ $customer->id }}</td>
                            <td>
                                <div class="d-flex">
                                    <div class="usr-img-frame me-2 rounded-circle">
                                        {{-- Placeholder image or user image --}}
                                        <img alt="avatar" class="img-fluid rounded-circle" src="{{Vite::asset('resources/images/profile-1.jpeg')}}">
                                    </div>
                                    <p class="align-self-center mb-0 user-name">{{ $customer->name ?? 'Unknown' }}</p>
                                </div>
                            </td>
                            <td><span class="inv-email">{{ $customer->email }}</span></td>
                            
                            {{-- Wallet Balance Logic --}}
                            <td>
                                <span class="inv-amount fw-bold {{ ($customer->wallet->balance ?? 0) < 0 ? 'text-danger' : 'text-success' }}">
                                    ${{ number_format($customer->wallet->balance ?? 0, 2) }}
                                </span>
                            </td>
                            
                            {{-- MODIFIED: Actions as Dropdown Menu --}}
                            <td class="text-center">
                                <div class="dropdown">
                                    {{-- Dropdown Toggle Button --}}
                                    <button class="btn btn-primary dropdown-toggle dropdown-toggle-action" 
                                            type="button" 
                                            data-bs-toggle="dropdown" 
                                            aria-expanded="false">
                                        Options
                                    </button>
                                    
                                    {{-- Dropdown Menu --}}
                                    <ul class="dropdown-menu">
                                        
                                        {{-- 1. View History --}}
                                        <li>
                                            <a href="{{ route('admin.wallet.show', $customer->id) }}" 
                                               class="dropdown-item">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                View Transaction History
                                            </a>
                                        </li>
                                        
                                        <li><hr class="dropdown-divider"></li>

                                        {{-- 2. Deposit Button (Triggers Modal) --}}
                                        <li>
                                            <a href="javascript:void(0);" 
                                               class="dropdown-item text-success" 
                                               data-bs-toggle="modal" 
                                               data-bs-target="#depositModal{{$customer->id}}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus-circle"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                                                Admin Deposit
                                            </a>
                                        </li>

                                        {{-- 3. Withdraw Button (Triggers Modal) --}}
                                        <li>
                                            <a href="javascript:void(0);" 
                                               class="dropdown-item text-danger" 
                                               data-bs-toggle="modal" 
                                               data-bs-target="#withdrawModal{{$customer->id}}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus-circle"><circle cx="12" cy="12" r="10"></circle><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                                                Admin Withdrawal
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            {{-- END MODIFIED --}}
                        </tr>

                        {{-- Deposit Modal (Kept unchanged) --}}
                        <div class="modal fade" id="depositModal{{$customer->id}}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <form action="{{ route('admin.wallet.deposit') }}" method="POST">
                                    @csrf
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Deposit to {{ $customer->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Amount</label>
                                                <input type="number" step="0.01" name="amount" class="form-control" required placeholder="0.00">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">Description (Optional)</label>
                                                <input type="text" name="description" class="form-control" placeholder="Reason for deposit">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-success">Confirm Deposit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- Withdraw Modal (Kept unchanged) --}}
                        <div class="modal fade" id="withdrawModal{{$customer->id}}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <form action="{{ route('admin.wallet.withdraw') }}" method="POST">
                                    @csrf
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Withdraw from {{ $customer->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                            {{-- Updated balance display in modal --}}
                                            <div class="alert alert-info">Current Balance: ${{ number_format($customer->wallet->balance ?? 0, 2) }}</div>
                                            <div class="form-group mb-3">
                                                <label class="form-label">Amount</label>
                                                <input type="number" step="0.01" name="amount" class="form-control" required placeholder="0.00">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">Description (Optional)</label>
                                                <input type="text" name="description" class="form-control" placeholder="Reason for withdrawal">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger">Confirm Withdraw</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Laravel Pagination Links --}}
            <div class="d-flex justify-content-center mt-4">
                {{-- This will render Bootstrap 5 compatible pagination links --}}
                {{ $customers->links() }}
            </div>
            
        </div>
    </div>
</div>
@endsection

@section('scripts')
    {{-- Initialize Tooltips for the icon buttons (now removed, but keeping the block for safety/future use) --}}
    <script>
        // Note: Tooltips are no longer strictly needed for the dropdown items 
        // as they have full text labels, but keeping this initialization script 
        // just in case other elements need it, and to handle Bootstrap dependencies.
        document.addEventListener('DOMContentLoaded', function () {
            // Find all elements with data-bs-toggle="tooltip" and initialize them
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                // Assuming Bootstrap 5 JS is available globally
                if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                }
                return null;
            }).filter(t => t !== null);
        });
    </script>
@endsection