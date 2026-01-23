<?php

namespace App\Http\Controllers\Web\Admin;

use App\Events\CouponCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Coupon\StoreCouponRequest;
use App\Http\Requests\Coupon\UpdateCouponRequest;
use App\Services\CouponService;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function __construct(protected CouponService $couponService) {}

    public function index()
    {
        $coupons = Coupon::latest()->paginate(10);

        return view('admin.apps.coupons.index', [
            'catName'     => 'app',
            'submenu'     => 'cupon',
            'title'       => 'Coupon List',
            "breadcrumbs" => ["Apps", "Coupon", "List"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
            'coupons'     => $coupons
        ]);
    }

    public function create()
    {
        return view('admin.apps.coupons.create', [
            'catName'     => 'app',
            'submenu'     => 'cupon',
            'title'       => 'Coupon Add',
            "breadcrumbs" => ["Apps", "Coupon", "Create"],
            'scrollspy'   => 0,
            'simplePage'  => 0
        ]);
    }

    public function store(StoreCouponRequest $request)
    {
        $couponData = $this->couponService->createCoupon($request->validated());
        
        event(new CouponCreated($couponData));
        
        return redirect()->route('admin.coupons.index')
            ->with('success', __('messages.coupon_created'));
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.apps.coupons.edit', [
            'catName'     => 'app',
            'submenu'     => 'cupon',
            'title'       => 'Coupon Edit',
            "breadcrumbs" => ["Apps", "Coupon", "Edit"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
            'coupon'      => $coupon
        ]);
    }

    public function update(UpdateCouponRequest $request, Coupon $coupon)
    {
        $this->couponService->updateCoupon($coupon, $request->validated());

        return redirect()->route('admin.coupons.index')
            ->with('success', __('messages.coupon_updated'));
    }

    public function destroy(Coupon $coupon)
    {
        $this->couponService->deleteCoupon($coupon);
        
        return redirect()->route('admin.coupons.index')
            ->with('success', __('messages.coupon_deleted'));
    }
}