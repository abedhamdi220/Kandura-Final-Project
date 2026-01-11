<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Service\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{

    public function __construct(protected DashboardService $dashboardService) {}

    public function analytics(): View
    {
        $data = $this->dashboardService->getAnalyticsData();

        $viewData = array_merge($data, [
            'catName'     => 'dashboard',
            'title'       => 'Analytics Dashboard',
            'breadcrumbs' => ['Dashboard', 'Analytics'],
            'scrollspy'   => 0,
            'simplePage'  => 0,
        ]);

        return view('admin.apps.dashboard.analytics', $viewData);
    }

    public function sales(): View
    {
        $data = $this->dashboardService->getSalesData();

        $viewData = array_merge($data, [
            'catName'     => 'dashboard',
            'title'       => 'Sales Admin',
            'breadcrumbs' => ['Dashboard', 'Sales'],
            'scrollspy'   => 0,
            'simplePage'  => 0,
        ]);

        return view('admin.apps.dashboard.sales', $viewData);
    }
}
