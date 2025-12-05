@extends('layouts.app')

@section('content')
<div class="layout-px-spacing">
    <div class="row layout-top-spacing">
        <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <h3>{{ __('menu.Edit Admin') }} {{ $admin->profile->name }}</h3>

                <form action="{{ route('admin.admins.update', $admin->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label>{{ __('menu.Name') }}</label>
                            <input type="text" name="name" class="form-control" value="{{ old({{ __('menu.Name') }}, $admin->profile->name) }}" required>
                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label>{{ __('menu.Email') }}</label>
                            <input type="email" name="email" class="form-control" value="{{ old({{ __('menu.Email') }}, $admin->email) }}" required>
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label>{{ __('menu.New Password (Leave blank to keep current)') }}</label>
                            <input type="password" name="password" class="form-control">
                            @error('password')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label>{{ __('menu.Confirm New Password') }}</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success mt-3">{{ __('menu.Update Admin') }}</button>
                    <a href="{{ route('admin.admins.index') }}" class="btn btn-dark mt-3">{{ __('menu.Cancel') }}</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
