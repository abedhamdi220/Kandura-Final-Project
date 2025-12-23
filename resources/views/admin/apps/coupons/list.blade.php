@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{asset('plugins/src/table/datatable/datatables.css')}}">
    @vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
    @vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="row layout-top-spacing">
    <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-8">
            <div class="d-flex justify-content-between align-items-center p-3">
                 <h4 class="mb-0">{{ __('menu.coupons') }}</h4>
                <a href="{{ route('coupons.create') }}" class="btn btn-primary">{{ __('menu.add_new_coupon') }}</a>
            </div>

            <div class="table-responsive">
                <table id="coupon-list" class="table table-hover mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th>{{ __('menu.code') }}</th>
                            <th>{{ __('menu.type') }}</th>
                            <th>{{ __('menu.value') }}</th>
                            <th>{{ __('menu.usage_limit') }}</th>
                            <th>{{ __('menu.status') }}</th>
                            <th>{{ __('menu.expires_at') }}</th>
                            <th class="text-center">{{ __('menu.Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coupons as $coupon)
                        <tr class="fade-in" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                            <td>
                                <span class="fw-bold text-primary">#{{ $coupon->code }}</span>
                            </td>
                            <td>
                                <span class="badge badge-light-secondary">{{ ucfirst($coupon->type) }}</span>
                            </td>
                            <td>
                                {{ $coupon->value }} {{ $coupon->type == 'percentage' ? '%' : __('menu.AED') }}
                            </td>
                            <td>
                                {{-- تم تعديل المسميات هنا لتطابق الموديل --}}
                                <span class="text-info">{{ $coupon->quantity }}</span> / {{ $coupon->limit > 0 ? $coupon->limit : __('menu.unlimited') }}
                            </td>
                            <td>
                                {{-- تم تعديل التحقق هنا ليعتمد على is_enabled --}}
                                @if($coupon->is_enabled)
                                    <span class="badge badge-light-success">{{ __('menu.active') }}</span>
                                @else
                                    <span class="badge badge-light-danger">{{ __('menu.inactive') }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $coupon->expires_at ? $coupon->expires_at->format('Y-m-d') : __('menu.Never') }}
                            </td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{ $coupon->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                    </a>

                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{ $coupon->id }}">
                                        <a class="dropdown-item" href="{{ route('coupons.edit', $coupon->id) }}">
                                            {{ __('menu.edit') }}
                                        </a>
                                        <form action="{{ route('coupons.destroy', $coupon->id) }}" method="POST" class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="dropdown-item text-danger confirm-delete">
                                                {{ __('menu.Delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init();

        // تشغيل التنبيهات
        const successMsg = @json(session('success'));
        if(successMsg) {
            Swal.fire({ icon: 'success', title: 'Success', text: successMsg });
        }

        // تأكيد الحذف
        document.querySelectorAll('.confirm-delete').forEach(button => {
            button.addEventListener('click', function() {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.closest('form').submit();
                    }
                });
            });
        });
    });
</script>
@endsection