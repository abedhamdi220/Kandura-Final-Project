<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coupon\StoreCouponRequest;
use App\Http\Requests\Coupon\UpdateCouponRequest;
use App\Models\Coupon;
use App\Models\Customer;
use App\Notifications\NewCouponCreated;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->paginate(10);
        
        return view('admin.apps.coupons.list', [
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
    
        $coupon = Coupon::create($request->validated());

        try {
            $customers = Customer::all();
            if ($customers->count() > 0) {
                Notification::send($customers, new NewCouponCreated($coupon));
            }
        } catch (\Exception $e) {
             Log::error('Coupon notification failed: ' . $e->getMessage());
        }

        return redirect()->route('coupons.index')->with('success', 'Coupon created successfully');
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
        $coupon->update($request->validated());

        return redirect()->route('coupons.index')->with('success', 'Coupon updated successfully');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('coupons.index')->with('success', 'Coupon deleted successfully');
    }
}
