<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function analytics()
    {
        return view('admin.dashboard.analytics', [
            'catName'    => 'dashboard',
            'title'      => 'CORK Admin - Multipurpose Bootstrap Dashboard Template',
            'breadcrumbs' => ['Dashboard', 'Analytics'],
            'scrollspy'  => 0,
            'simplePage' => 0
        ]);
    }

    public function sales()
    {
        return view('admin.dashboard.sales', [
            'catName'    => 'dashboard',
            'title'      => 'Sales Admin',
            'breadcrumbs' => ['Dashboard', 'Sales'],
            'scrollspy'  => 0,
            'simplePage' => 0
        ]);
    }
}
