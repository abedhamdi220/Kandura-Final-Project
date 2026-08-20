@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{asset('plugins/src/flatpickr/flatpickr.css')}}">
    @vite(['resources/scss/light/plugins/flatpickr/custom-flatpickr.scss'])
    @vite(['resources/scss/dark/plugins/flatpickr/custom-flatpickr.scss'])
@endsection

@section('content')
<div class="row layout-top-spacing">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="doc-container">
            <form action="{{ route('admin.coupons.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-xl-9">

                        <div class="invoice-content">
                            <div class="invoice-detail-body p-4">
                                <div class="invoice-detail-title mb-4">
                                    <h4>{{ __('menu.create_new_coupon') }}</h4>
                                </div>

                                <div class="invoice-detail-header">
                                    <div class="row g-4">
                                        <!-- Coupon Code -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="code" class="form-label">{{ __('menu.coupon_code') }} <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="code" name="code" placeholder="e.g. SUMMER2024" value="{{ old( __('menu.code') ) }}" required>
                                                @error('code') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <!-- Discount Type -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="type" class="form-label">{{ __('menu.discount_type') }}<span class="text-danger">*</span></label>
                                                <select class="form-select" id="type" name="type" required>
                                                    <option value="fixed" {{ old('type') == 'fixed' ? 'selected' : '' }}>{{ __('menu.fixed_amount') }}</option>
                                                    <option value="percentage" {{ old('type') == 'percentage' ? 'selected' : '' }}>{{ __('menu.percentage') }}</option>
                                                </select>
                                                @error('type') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <!-- Value -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="value" class="form-label">{{ __('menu.discount_value') }} <span class="text-danger">*</span></label>
                                                <input type="number" step="0.01" class="form-control" id="value" name="value" placeholder="e.g. 10.00" value="{{ old( __('menu.value')  ) }}" required>
                                                @error('value') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <!-- Usage Limit -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="limit" class="form-label">{{ __('menu.usage_limit') }} <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control" id="limit" name="limit" placeholder="Max number of redemptions" value="{{ old( __('menu.limit') ) }}" required>
                                                @error('limit') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3">
                        <div class="invoice-actions">
                            <div class="invoice-action-currency mb-4">
                                <div class="form-group mb-0">
                                    <label class="form-label">{{ __('menu.expiry_date') }}</label>
                                    <input id="expires_at" name="expires_at" class="form-control flatpickr flatpickr-input active" type="text" placeholder="Select Date..." value="{{ old('expires_at') }}">
                                    @error('expires_at') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="invoice-action-tax mb-4">
                                <h5>{{ __('menu.status') }}</h5>
                                <div class="form-check form-switch form-check-primary">
                                    <input class="form-check-input" type="checkbox" role="switch" id="is_enabled" name="is_enabled" value="1" checked>
                                    <label class="form-check-label" for="is_enabled">{{ __('menu.enable_coupon') }}</label>
                                </div>
                            </div>

                            <div class="invoice-actions-btn">
                                <div class="invoice-action-btn">
                                    <div class="row">
                                        <div class="col-xl-12 col-md-12">
                                            <button type="submit" class="btn btn-primary btn-send w-100">{{ __('menu.save_notify') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="{{asset('plugins/src/flatpickr/flatpickr.js')}}"></script>
    <script>
        flatpickr(document.getElementById('expires_at'), {
            dateFormat: "Y-m-d H:i",
            enableTime: true,
            minDate: "today"
        });
    </script>
@endsection
