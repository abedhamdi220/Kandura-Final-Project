<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\City;
use App\Http\Controllers\Controller;
use App\Services\AddressService;
use App\Http\Requests\Address\FilterAddressRequest;

class AddressController extends Controller
{
    public function __construct(protected AddressService $service) {}

    public function index(FilterAddressRequest $request)
    {
        $filters = $request->validated();
        $cities = City::select('id', 'name')->get();
        $addresses = $this->service->list($filters, 10);

        return view('admin.apps.Addresses.index', [
            'addresses' => $addresses,
            'cities'    => $cities,
            'filters'   => $filters,
            'catName'   => 'addresses',
            'scrollspy' => 0,
            'simplePage'=> 0,
            'title'     => 'Customer Addresses',
        ]);
    }
}
