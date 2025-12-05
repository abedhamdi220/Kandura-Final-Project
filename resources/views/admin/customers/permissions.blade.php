@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{asset('plugins/src/table/datatable/datatables.css')}}">
    @vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
    @vite(['resources/scss/light/assets/apps/invoice-list.scss'])

    @vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
    @vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
@endsection

@section('content')
<div class="container-xxl">
    <div class="row">
        <div class="col-12">
            <div class="widget-content widget-content-area br-8 p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4>  :{{ __('menu.Edit Permissions') }}{{ $customer->profile?->name ?? $customer->phone }}</h4>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary"> {{ __('menu.Back To Index') }}</a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('admin.customers.update_permissions', $customer->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        @foreach($permissions as $permission)
                            <div class="col-md-4 col-sm-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           name="permissions[]"
                                           id="perm_{{ $permission->id }}"
                                           value="{{ $permission->name }}"
                                           {{ in_array($permission->name, $customerPermissions) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"> {{ __('menu.Save Changes') }}</button>
                        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">{{ __('menu.cancel') }}</a>
                    </div>
                </form>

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
