@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{asset('plugins/src/table/datatable/datatables.css')}}">
@vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
@vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
@endsection

@section('content')
<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">

        <div class="row layout-top-spacing">
            <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">

                <div class="widget-content widget-content-area br-8">
                    <div class="row mb-4 px-3 pt-3">
                        <div class="col-md-8 d-flex align-items-center">
                            <h3 class="m-0">{{ $title ?? 'Design Options' }}</h3>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ route('admin.design-options.create') }}" class="btn btn-primary">{{ __('menu.Create New') }}</a>
                        </div>
                    </div>

                    <form action="{{ route('admin.design-options.index') }}" method="GET" class="px-3 mb-4">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <select name="type" class="form-select" onchange="this.form.submit()">
                                    <option value="">{{ __('menu.All Types') }}</option>
                                    @foreach($types as $type)
                                        <option value="{{ $type->value }}" {{ request('type') == $type->value ? 'selected' : '' }}>
                                            {{ $type->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" placeholder="{{ __('menu.Search') }}" value="{{ request('search') }}">
                            </div>

                            <div class="col-md-2">
                                <select name="per_page" class="form-select" onchange="this.form.submit()">
                                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                </select>
                            </div>

                            <div class="col-md-2 text-end">
                                <a href="{{ route('admin.design-options.index') }}" class="btn btn-outline-secondary">{{ __('menu.Reset') }}</a>
                            </div>
                        </div>
                    </form>


                    <div class="table-responsive">
                        <table id="design-options-list" class="table dt-table-hover" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('menu.Name (Arabic)') }}</th>
                                    <th>{{ __('menu.Name (English)') }}</th>
                                    <th>{{ __('menu.Type') }}</th>
                                    <th>{{ __('menu.Price Adj.') }}</th>
                                    <th>{{ __('menu.Status') }}</th>
                                    <th class="no-content text-center">{{ __('menu.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($Options as $option)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $option->getTranslation('name', 'ar') }}</td>
                                    <td>{{ $option->getTranslation('name', 'en') }}</td>
                                    <td>
                                        <span class="badge badge-info">{{ $option->type->label() }}</span>
                                    </td>
                                    <td>{{ $option->price_adjustment }}</td>
                                    <td>
                                        @if($option->is_active)
                                        <span class="badge badge-success">{{ __('menu.active') }}</span>
                                        @else
                                        <span class="badge badge-danger">{{ __('menu.inactive') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{ $option->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                                                    <circle cx="12" cy="12" r="1"></circle>
                                                    <circle cx="19" cy="12" r="1"></circle>
                                                    <circle cx="5" cy="12" r="1"></circle>
                                                </svg>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{ $option->id }}">
                                                <a class="dropdown-item" href="{{ route('admin.design-options.edit', $option->id) }}">{{ __('menu.edit') }}</a>
                                                <form action="{{ route('admin.design-options.destroy', $option->id) }}" method="POST" class="d-inline-block w-100">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item" onclick="return confirm('Are you sure?')">{{ __('menu.Delete') }}</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">{{ __('menu.No Design Options Found') }}</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="px-3 pt-3">
                        {{ $Options->withQueryString()->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
