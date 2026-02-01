<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Administration\UpdatePermissionsRequest;
use App\Models\Customer;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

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

  /**
   * واجهة تعديل صلاحيات العميل وأدواره
   */
   public function editPermissions(Customer $customer)
    {
        // 1. جلب صلاحيات العميل فقط
        $permissions = Permission::where('guard_name', 'customer')->orderBy('name')->get();

        // 2. جلب أدوار العميل فقط
        $roles = Role::where('guard_name', 'customer')->with('permissions')->get();

        // 3. عرض View العملاء
        return view('admin.apps.customers.permissions', [
            'customer'            => $customer,
            'permissions'         => $permissions,
            'roles'               => $roles,

            // بيانات الصلاحيات الحالية
            'currentPermissions'  => $customer->permissions->pluck('name')->toArray(),
            'currentRoles'        => $customer->roles->pluck('name')->toArray(),

            'catName'             => 'customers',
            'title'               => 'Customer Permissions',
            'breadcrumbs'         => ["Customers", "Permissions"],
            'scrollspy'           => 0,
            'simplePage'          => 0
        ]);
    }

    /**
     * حفظ صلاحيات العميل
     */
    public function updatePermissions(UpdatePermissionsRequest $request, Customer $customer)
    {
        // تحديث الأدوار والصلاحيات الخاصة بالعميل
        $customer->syncRoles($request->roles ?? []);
        $customer->syncPermissions($request->permissions ?? []);

        return redirect()->route('admin.customers.index')
            ->with('success', __('messages.customer_permissions_updated'));
    }
}
