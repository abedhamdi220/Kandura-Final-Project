<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Address\StoreAddressRequest;
use App\Http\Requests\Address\UpdateAddressRequest;
use App\Http\Resources\Global\AddressResource;
use App\Http\Service\Customer\AddressService;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function __construct(protected AddressService $service) {}

    public function index(Request $request)
    {
        $filters = $request->only(['city', 'country', 'user_name', 'sort_by', 'sort_dir', 'customer_id']);
        $perPage = $request->get('per_page', 10);

        $list = $this->service->list($filters, $perPage);

        return api_paginate(AddressResource::collection($list));
    }

    public function store(StoreAddressRequest $request)
    {
        $data = $request->validated();
        $add = $this->service->createAddress($data);

        return api_success(new AddressResource($add), "Address created successfully", 201);
    }

    public function update(UpdateAddressRequest $request, Address $address)
    {
        $data = $request->validated();
        $updated_data = $this->service->updateAddress($data, $address);

        return api_success(new AddressResource($updated_data), "Address updated successfully");
    }

    public function show(Address $address)
    {
        return api_success(new AddressResource($address->load('customer')));
    }

    public function destroy(Address $address)
    {
        $this->service->deleteAddress($address);
        return api_success(null, "Address deleted successfully");
    }
}
