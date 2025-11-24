<?php

namespace App\Http\Controllers\Global;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Api\LoginRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Resources\Global\ProfileResource;
use App\Http\Service\Global\ProfileCustomerService;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function __construct(protected ProfileCustomerService $Service) {}



    public function show()
    {
        $customer = $this->Service->showProfile();
        return api_success(new ProfileResource($customer));
    }

    public function update(UpdateProfileRequest $request)
    {
        $attrs = $request->validated();
        if ($request->hasFile('profile_image')) {
            $attrs['profile_image'] = $request->file('profile_image');
        }
        try {
            $updatedCustomer = $this->Service->updateProfile($attrs);
            return api_success(new ProfileResource($updatedCustomer), 'Profile updated successfully');
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 400);
        }
    }
    
}
