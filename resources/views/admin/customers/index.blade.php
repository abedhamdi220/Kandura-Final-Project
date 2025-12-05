@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{asset('plugins/src/table/datatable/datatables.css')}}">
    @vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
    @vite(['resources/scss/light/assets/apps/invoice-list.scss'])

    @vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
    @vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
@endsection

@section('content')
<div class="row" id="cancel-row">
    <div class="col-xl-12 col-lg-12 col-sm-12 layout-top-spacing layout-spacing">
        <div class="widget-content widget-content-area br-8">
            <table id="invoice-list" class="table dt-table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th class="checkbox-column">{{ __('menu.Record no.') }} </th>
                        <th>{{ __('menu.Customer Id') }}</th>
                        <th>{{ __('menu.Name') }}</th>
                        <th> {{ __('menu.Phone') }}</th>
                        <th>{{ __('menu.Status') }}</th>
                        <th>{{ __('menu.Permissions') }}</th>
                        <th>{{ __('menu.Date') }}</th>
                        <th>{{ __('menu.Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                        <tr>
                            <td class="checkbox-column">{{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}</td>
                            <td>
                                <span class="inv-number">{{ $customer->id }}</span>
                            </td>
                            <td>
                                <div class="d-flex">
                                    <div class="usr-img-frame me-2 rounded-circle">
                                        @php
                                            $avatar = $customer->media->first();
                                            $avatarUrl = $avatar?->getUrl() ?? Vite::asset('resources/images/profile-12.jpeg');
                                        @endphp
                                        <img alt="avatar" class="img-fluid rounded-circle" src="{{ $avatarUrl }}">
                                    </div>
                                    <p class="align-self-center mb-0 user-name">{{ $customer->profile?->name ?? $customer->phone }}</p>
                                </div>
                            </td>
                            <td>
                                <span class="inv-email">{{ $customer->email ?? $customer->phone ?? '-' }}</span>
                            </td>
                            <td>
                                @if($customer->permissions->count() > 0)
                                    <span class="badge badge-light-success inv-status">{{ __('menu.Has permissions') }}</span>
                                @else
                                    <span class="badge badge-light-warning inv-status">{{ __('menu.No permissions') }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-light-info">{{ $customer->permissions->count() }}</span>
                            </td>
                            <td>
                                <span class="inv-date">{{ optional($customer->created_at)->format('d M') }}</span>
                            </td>
                            <td>
                                <a class="badge badge-light-primary text-start me-2 action-edit" href="{{ route('admin.customers.edit_permissions', $customer->id) }}" title="Edit Permissions">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shield">
                                        <path d="M12 2l6 3v5c0 5-3.58 9.74-6 12-2.42-2.26-6-7-6-12V5l6-3z"></path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-3">
                {{ $customers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="{{asset('plugins/src/global/vendors.min.js')}}"></script>
    @vite(['resources/js/custom.js'])
    <script src="{{asset('plugins/src/table/datatable/datatables.js')}}"></script>
    <script src="{{asset('plugins/src/table/datatable/button-ext/dataTables.buttons.min.js')}}"></script>
    @vite(['resources/js/apps/invoice-list.js'])
@endsection
