<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Designs\FilterDesignRequest;
use App\Http\Requests\Designs\StoreDesignRequest;
use App\Http\Requests\Designs\UpdateDesignRequest;
use App\Http\Service\Global\DesignService;
use App\Models\Design;
use Illuminate\Support\Facades\Auth;



class DesignController extends Controller
{
    public function __construct(protected DesignService $service) {}
    public function index(FilterDesignRequest $request)
    {
        $filters = $request->validated();
        try {
            $user = Auth::guard('admin')->check()
                ? Auth::guard('admin')->user()
                : Auth::guard('customer')->user();

            $guard = Auth::guard('admin')->check() ? 'admin' : 'customer';
            $designs = $this->service->getDesigns($filters, $user, $guard);
            return api_paginate($designs);
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 400);
        }
    }
    public function store(StoreDesignRequest $request)
    {
        $val = $request->validated();
        $customerId = Auth::guard('customer')->id();
        try {
            $design = $this->service->createDesign($val, $customerId);
            return api_success($design);
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 400);
        }
    }
    public function show(Design $design)
    {
        $design->load(['size', 'options', 'customer', 'media']);
        return api_success($design);
    }
    public function update(UpdateDesignRequest $request, Design $design)
    {
        $val = $request->validated();
        try {
            $updateDesign = $this->service->updateDesign($val, $design);
            return api_success($updateDesign);
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 400);
        }
    }
    public function destroy(Design $design)
    {
        try {
            $this->service->deleteDesign($design);
            return api_success(null, 'Design deleted successfully');
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 400);
        }
    }
}
