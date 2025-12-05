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
                        <th>Admin Id{{ __('menu.Admin Id') }}</th>
                        <th>{{ __('menu.Name') }}</th>
                        <th>{{ __('menu.Email') }}</th>
                        <th>{{ __('menu.Status') }}</th>
                        <th>{{ __('menu.Roles') }}</th>
                        <th>{{ __('menu.Date') }}</th>
                        <th>{{ __('menu.Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $admin)
                    <tr>
                        <td class="checkbox-column">{{ $loop->iteration + ($admins->currentPage() - 1) * $admins->perPage() }}</td>
                        <td>
                            <span class="inv-number">{{ $admin->id }}</span>
                        </td>
                        <td>
                            <div class="d-flex">
                                <div class="usr-img-frame me-2 rounded-circle">
                                    @php
                                    $avatar = $admin->media->first ?? null;
                                    $avatarUrl = $avatar?->getUrl() ?? Vite::asset('resources/images/profile-12.jpeg');
                                    @endphp
                                    <img alt="avatar" class="img-fluid rounded-circle" src="{{ $avatarUrl }}">
                                </div>
                                <p class="align-self-center mb-0 user-name">{{ $admin->profile?->name ?? $admin->email ?? 'N/A' }}</p>
                            </div>
                        </td>
                        <td>
                            <span class="inv-email">{{ $admin->email ?? '-' }}</span>
                        </td>
                        <td>
                            @php
                            $isActive = $admin->profile?->is_active ?? true;
                            @endphp
                            @if($isActive)
                            <span class="badge badge-light-success inv-status">{{ __('menu.active') }}</span>
                            @else
                            <span class="badge badge-light-warning inv-status">{{ __('menu.inactive') }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-light-info">{{ $admin->getRoleNames()->count() }}</span>
                        </td>
                        <td>
                            <span class="inv-date">{{ optional($admin->created_at)->format('d M') }}</span>
                        </td>
                        <td>
                            <a class="badge badge-light-primary text-start me-2 action-edit" href="{{ route('admin.admins.edit', $admin->id) }}" title="Edit Admin">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2">
                                    <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                </svg>
                            </a>
                            <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this admin?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="badge badge-light-danger text-start" style="border:none; background:none; padding:0;" title="Delete Admin">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user-minus">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="8.5" cy="7" r="4"></circle>
                                        <line x1="23" y1="11" x2="17" y2="11"></line>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-3">
                {{ $admins->links() }}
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
