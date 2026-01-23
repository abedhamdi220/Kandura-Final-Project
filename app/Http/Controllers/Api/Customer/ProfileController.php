<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;

use App\Http\Requests\Profile\UpdateCustomerProfileRequest;
use App\Http\Resources\Global\ProfileResource;
use App\Services\ProfileService;




class ProfileController extends Controller
{
    public function __construct(protected ProfileService  $Service) {}

    public function show()
    {
        $customer = $this->Service->showProfile();
        return api_success(new ProfileResource($customer));
    }

    public function update(UpdateCustomerProfileRequest $request)
    {
        $attrs = $request->validated();
        if ($request->hasFile('profile_image')) {
            $attrs['profile_image'] = $request->file('profile_image');
        }
        try {
            $updatedCustomer = $this->Service->updateProfile($attrs);
            return api_success(new ProfileResource($updatedCustomer), __('messages.profile_updated'));
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 400);
        }
    }

}