<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Administration\UpdatePermissionsRequest;
use App\Http\Requests\Administration\FilterRolePermissionRequest; 
use App\Models\Customer;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CustomerManagementController extends Controller
{

  public function index(FilterRolePermissionRequest $request)
  {
    $filters = $request->validated();
    if(isset($filters['q'])) {
        $filters['search'] = $filters['q'];
    }

    $perPage = $request->integer('perPage', 10);
    $customers = Customer::with(['roles', 'permissions'])
        ->filter($filters)
        ->paginate($perPage)
        ->withQueryString();

    $roles = Role::where('guard_name', 'customer')->pluck('name');
    $permissions = Permission::where('guard_name', 'customer')->pluck('name');

    return view('admin.apps.customers.index', [
      'catName'     => 'customers',
      'title'       => 'Customers',
      'customers'   => $customers,
      'roles'       => $roles,
      'permissions' => $permissions,
      "breadcrumbs" => ["Customers", "Index"],
      'scrollspy'   => 0,
      'simplePage'  => 0
    ]);
  }

   public function editPermissions(Customer $customer)
    {
        $permissions = Permission::where('guard_name', 'customer')->orderBy('name')->get();
        $roles = Role::where('guard_name', 'customer')->with('permissions')->get();

        return view('admin.apps.customers.permissions', [
            'customer'            => $customer,
            'permissions'         => $permissions,
            'roles'               => $roles,
            'currentPermissions'  => $customer->permissions->pluck('name')->toArray(),
            'currentRoles'        => $customer->roles->pluck('name')->toArray(),
            'catName'             => 'customers',
            'title'               => 'Customer Permissions',
            'breadcrumbs'         => ["Customers", "Permissions"],
            'scrollspy'           => 0,
            'simplePage'          => 0
        ]);
    }

    public function updatePermissions(UpdatePermissionsRequest $request, Customer $customer)
    {
        $customer->syncRoles($request->roles ?? []);
        $customer->syncPermissions($request->permissions ?? []);

        return redirect()->route('admin.customers.index')
            ->with('success', __('messages.customer_permissions_updated'));
    }
}
