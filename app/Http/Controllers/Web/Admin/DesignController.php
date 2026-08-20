<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Design\FilterDesignRequest;
use App\Services\DesignService;
use App\Models\Design;
use App\Models\DesignOption;
use App\Models\Size;

class DesignController extends Controller
{
    public function __construct(protected DesignService $designService) {}
    public function index(FilterDesignRequest $request)
    {
        $filters = $request->validated();

        $designs = $this->designService->getDesigns(
            filters: $filters,
        );

        $sizes = Size::all();
        $designOptions = DesignOption::where('is_active', true)->get();

        return view(
            'admin.apps.designs.index',
            [
                'catName' => 'designs',
                'submenu' => 'designs',
                'designs' => $designs,
                'sizes' => $sizes,
                'designOptions' => $designOptions,
                'title' => 'Design List',
                "breadcrumbs" => ["Apps", "Design", "List"],
                'scrollspy' => 0,
                'simplePage' => 0
            ]
        );
    }

    public function show($id)
    {

        $design = Design::with(['customer', 'size', 'media', 'options', 'reviews'])
            ->findOrFail($id);

        return view('admin.apps.designs.show',   [
            'design' => $design,
            'currentDesignId' => $design->id,
            'catName' => 'designs',
            'submenu' => 'designs',
            'title' => 'Design  Details',
            "breadcrumbs" => ["Apps", "Design", "Show"],
            'scrollspy' => 0,
            'simplePage' => 0
        ]);
    }
}
