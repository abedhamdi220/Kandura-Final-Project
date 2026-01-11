<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\Customers\UpdateCustomerPermissionsRequest; 

class CustomerManagementController extends Controller
{
  public function index(Request $request)
  {
    $perPage = $request->integer('perPage', 10);
    $q = $request->get('q');
    
    $customers = Customer::filterCustomers($q)->paginate($perPage);

    return view('admin.apps.customers.index', [
      'catName'     => 'customers',
      'title'       => 'Customers',
      'customers'   => $customers,
      "breadcrumbs" => ["Customers", "Index"],
      'scrollspy'   => 0,
      'simplePage'  => 0
    ]);
  }

  public function editPermissions(Customer $customer)
  {
    $permissions = Permission::where('guard_name', 'customer')->get();
    $customerPermissions = $customer->permissions->pluck('name')->toArray();

    return view('admin.apps.customers.permissions', [
      'catName'             => 'customers',
      'title'               => 'customer managment',
      'customer'            => $customer,
      'permissions'         => $permissions,
      'customerPermissions' => $customerPermissions,
      "breadcrumbs"         => ["User", "Profile"],
      'scrollspy'           => 0,
      'simplePage'          => 0
    ]);
  }

  public function updatePermissions(UpdateCustomerPermissionsRequest $request, Customer $customer)
  {
    $customer->syncPermissions($request->permissions ?? []);

    return redirect()->route('admin.customers.index')
      ->with('success', __('messages.customer_permissions_updated'));
  }
}