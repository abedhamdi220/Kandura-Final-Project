@extends('layouts.app')

@section('styles')

    <link rel="stylesheet" href="{{ asset('plugins/src/table/datatable/datatables.css') }}">
    @vite(['resources/scss/light/assets/apps/invoice-list.scss'])
    @vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
  
        .filter-bar {
            display: flex;
            gap: .75rem;
            align-items: center;
            flex-wrap: wrap;
            padding: .6rem;
            border-radius: .6rem;
            background: linear-gradient(180deg, #ffffff, #fbfbff);
            box-shadow: 0 8px 30px rgba(12, 38, 63, 0.04);
            margin-bottom: 1rem;
        }

        .filter-item {
            flex: 1 1 200px;
            min-width: 160px;
        }

 
        .input-group .form-control, .form-select {
            border-radius: .45rem;
            height: 44px;
            box-shadow: none;
            border: 1px solid rgba(15, 23, 42, 0.06);
        }

        .input-group .btn {
            border-radius: .45rem;
            height: 44px;
        }


        .input-with-icon {
            position: relative;
        }
        .input-with-icon .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            font-size: 14px;
            color: rgba(2, 6, 23, 0.35);
        }
        .input-with-icon .form-control {
            padding-left: 36px;
        }


        .table-responsive {
            overflow-x: auto;
            overflow-y: visible; 
        }

        .table td, .table th {
            overflow: visible;
            vertical-align: middle;
        }

    
        .table-hover tbody tr {
            transition: transform .12s ease, box-shadow .12s ease, background-color .12s ease;
            transform-origin: center;
            position: relative;
            z-index: 1;
        }
        .table-hover tbody tr:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 40px rgba(12, 38, 63, 0.08);
            background-color: #fbfbff;
            z-index: 5;
        }

       
        .btn-sm {
            padding: .35rem .5rem;
            border-radius: .375rem;
            box-shadow: 0 8px 20px rgba(2, 6, 23, 0.07);
            transition: transform .12s ease, box-shadow .12s ease;
        }
        .btn-sm:active {
            transform: translateY(1px);
        }

        .badge {
            border-radius: .5rem;
            padding: .3rem .6rem;
            font-size: .8125rem;
            font-weight: 500;
        }


        .usr-img-frame {
            width: 36px;
            height: 36px;
            overflow: hidden;
            border: 2px solid #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .usr-img-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }


        .pagination {
            margin: 0;
            justify-content: flex-end;
        }


        @media (max-width: 768px) {
            .filter-bar { padding: .5rem; gap: .5rem; }
            .filter-item { flex: 1 1 140px; }
            .input-with-icon .search-icon { left: 10px; }
        }
    </style>
@endsection

@section('content')
<div class="layout-px-spacing">


    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ __('menu.Customer Management') }}</h4>
     
    </div>

    <div class="row layout-top-spacing">
        <div class="col-12">
            <div class="widget-content widget-content-area br-6">

        
                <form method="GET" id="filterForm" class="mb-3">
                    <div class="filter-bar">
                        <div class="filter-item input-with-icon">
                            <span class="search-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            </span>
                            <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="{{ __('menu.Search') }} (ID, Name, Phone...)">
                        </div>

                        <div class="filter-item">
                            <select name="perPage" id="perPageSelect" class="form-select">
                                @foreach([7, 10, 20, 50, 100] as $n)
                                    <option value="{{ $n }}" {{ (int)request('perPage', 10) === $n ? 'selected' : '' }}>
                                        {{ $n }} {{ __('menu.results') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex gap-2 align-items-center">
                            <button class="btn btn-outline-primary" type="submit">{{ __('menu.Filter') }}</button>
                            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary" title="{{ __('menu.Reset') }}">
                                {{ __('menu.Reset') }}
                            </a>
                        </div>
                    </div>
                </form>

 
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('menu.Record no.') }}</th>
                                <th>{{ __('menu.Customer Id') }}</th>
                                <th>{{ __('menu.Name') }}</th>
                                <th>{{ __('menu.Phone') }} / {{ __('menu.Email') }}</th>
                                <th>{{ __('menu.Status') }}</th>
                                <th>{{ __('menu.Permissions') }}</th>
                                <th>{{ __('menu.Date') }}</th>
                                <th class="text-end">{{ __('menu.Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                                <tr data-aos="fade-up" class="fade-in">
                                    <td>{{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}</td>
                                    <td>
                                        <span class="fw-bold text-primary">#{{ $customer->id }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="usr-img-frame me-2 rounded-circle">
                                                @php
                                                    $avatar = $customer->media->first();
                                                    $avatarUrl = $avatar?->getUrl() ?? Vite::asset('resources/images/profile-12.jpeg');
                                                @endphp
                                                <img alt="avatar" class="img-fluid rounded-circle" src="{{ $avatarUrl }}">
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold text-dark">{{ $customer->profile?->name ?? 'Guest' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            @if($customer->phone)
                                                <span class="text-dark">{{ $customer->phone }}</span>
                                            @endif
                                            @if($customer->email)
                                                <small class="text-muted">{{ $customer->email }}</small>
                                            @endif
                                            @if(!$customer->phone && !$customer->email)
                                                -
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($customer->permissions->count() > 0)
                                            <span class="badge badge-light-success">{{ __('menu.Has permissions') }}</span>
                                        @else
                                            <span class="badge badge-light-warning">{{ __('menu.No permissions') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-light-info">{{ $customer->permissions->count() }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ optional($customer->created_at)->format('d M, Y') }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.customers.edit_permissions', $customer->id) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Edit Permissions">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shield me-1"><path d="M12 2l6 3v5c0 5-3.58 9.74-6 12-2.42-2.26-6-7-6-12V5l6-3z"></path></svg>
                                            {{ __('menu.Permissions') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="feather feather-inbox text-muted mb-2"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path></svg>
                                            <span class="text-muted">{{ __('menu.No data available in table') }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                    <div class="small text-muted">
                        @if($customers->total() > 0)
                            @php
                                $from = ($customers->currentPage() - 1) * $customers->perPage() + 1;
                                $to = min($customers->currentPage() * $customers->perPage(), $customers->total());
                            @endphp
                            {{ __('menu.Showing') }} <strong>{{ $from }}</strong> {{ __('menu.to') }} <strong>{{ $to }}</strong> {{ __('menu.of') }} <strong>{{ $customers->total() }}</strong>
                        @endif
                    </div>

                    <div>
                        {{ $customers->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.AOS) {
                AOS.init({
                    duration: 600,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 50
                });
            }
            document.querySelectorAll('.fade-in').forEach((el, idx) => {
                setTimeout(() => el.classList.add('show'), 80 * (idx + 1));
            });
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });

            @if(session('success'))
                Toast.fire({ icon: 'success', title: {!! json_encode(session('success')) !!} });
            @endif

            @if(session('error'))
                Toast.fire({ icon: 'error', title: {!! json_encode(session('error')) !!} });
            @endif
            const perPageSelect = document.getElementById('perPageSelect');
            if (perPageSelect) {
                perPageSelect.addEventListener('change', function () {
                    const form = document.getElementById('filterForm');
                    const urlParams = new URLSearchParams(new FormData(form));
                    urlParams.set('page', 1); 
                    urlParams.set('perPage', this.value);
                    window.location.search = urlParams.toString();
                });
            }
        });
    </script>
@endsection