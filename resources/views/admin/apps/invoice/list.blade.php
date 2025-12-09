@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{asset('plugins/src/table/datatable/datatables.css')}}">
    @vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
    @vite(['resources/scss/light/assets/apps/invoice-list.scss'])

    @vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
    @vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
    
    <style>
        /* تنسيق بسيط للأزرار الإضافية */
        .action-btn { cursor: pointer; }
    </style>
@endsection

@section('content')
<div class="row" id="cancel-row">
    
    {{-- عرض رسائل النجاح أو الخطأ --}}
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

    <div class="col-xl-12 col-lg-12 col-sm-12 layout-top-spacing layout-spacing">
        <div class="widget-content widget-content-area br-8">
            <table id="invoice-list" class="table dt-table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th class="checkbox-column"> # </th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Current Balance</th>
                        <th>Joined At</th>
                        <th>Wallet Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td class="checkbox-column"> {{ $loop->iteration }} </td>
                        <td>
                            <div class="d-flex">
                                <div class="usr-img-frame me-2 rounded-circle">
                                    {{-- صورة افتراضية أو صورة الزبون --}}
                                    <img alt="avatar" class="img-fluid rounded-circle" src="{{ $customer->image_url ?? Vite::asset('resources/images/profile-12.jpeg') }}">
                                </div>
                                <p class="align-self-center mb-0 user-name"> {{ $customer->name }} </p>
                            </div>
                        </td>
                        <td>
                            <span class="inv-email">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg> 
                                {{ $customer->email }}
                            </span>
                        </td>
                        
                        {{-- عرض الرصيد --}}
                        <td>
                            <span class="inv-amount text-success font-weight-bold">
                                ${{ number_format($customer->wallet ? $customer->wallet->balance : 0, 2) }}
                            </span>
                        </td>
                        
                        <td>
                            <span class="inv-date">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg> 
                                {{ $customer->created_at->format('d M Y') }}
                            </span>
                        </td>
                        
                        <td>
                            {{-- زر الإيداع --}}
                            <a class="badge badge-light-success text-start me-2 action-btn" 
                               data-bs-toggle="modal" 
                               data-bs-target="#depositModal"
                               onclick="setModalData('deposit', {{ $customer->id }}, '{{ $customer->name }}')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus-circle"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                                Deposit
                            </a>

                            {{-- زر السحب --}}
                            <a class="badge badge-light-danger text-start action-btn" 
                               data-bs-toggle="modal" 
                               data-bs-target="#withdrawModal"
                               onclick="setModalData('withdraw', {{ $customer->id }}, '{{ $customer->name }}')">
                               <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus-circle"><circle cx="12" cy="12" r="10"></circle><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                               Withdraw
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No customers found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Deposit Modal -->
<div class="modal fade" id="depositModal" tabindex="-1" role="dialog" aria-labelledby="depositModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('admin.wallet.deposit') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="depositModalLabel">Deposit Money to <span id="deposit-customer-name"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="customer_id" id="deposit-customer-id">
                    <div class="form-group">
                        <label>Amount</label>
                        <input type="number" name="amount" class="form-control" step="0.01" min="1" required placeholder="Enter amount">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Deposit</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Withdraw Modal -->
<div class="modal fade" id="withdrawModal" tabindex="-1" role="dialog" aria-labelledby="withdrawModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('admin.wallet.withdraw') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="withdrawModalLabel">Withdraw Money from <span id="withdraw-customer-name"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="customer_id" id="withdraw-customer-id">
                    <div class="form-group">
                        <label>Amount</label>
                        <input type="number" name="amount" class="form-control" step="0.01" min="1" required placeholder="Enter amount">
                    </div>
                    <p class="text-danger mt-2"><small>* Action cannot be undone if balance is insufficient.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Withdraw</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
    <script src="{{asset('plugins/src/global/vendors.min.js')}}"></script>
    @vite(['resources/js/custom.js'])
    <script src="{{asset('plugins/src/table/datatable/datatables.js')}}"></script>
    <script src="{{asset('plugins/src/table/datatable/button-ext/dataTables.buttons.min.js')}}"></script>
    @vite(['resources/js/apps/invoice-list.js'])

    <script>
        // دالة بسيطة لملء البيانات داخل المودال عند الضغط على الزر
        function setModalData(type, customerId, customerName) {
            if(type === 'deposit') {
                document.getElementById('deposit-customer-id').value = customerId;
                document.getElementById('deposit-customer-name').innerText = customerName;
            } else if (type === 'withdraw') {
                document.getElementById('withdraw-customer-id').value = customerId;
                document.getElementById('withdraw-customer-name').innerText = customerName;
            }
        }
    </script>
@endsection