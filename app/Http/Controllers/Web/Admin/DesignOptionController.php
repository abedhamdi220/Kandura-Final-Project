<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\DesignOptionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Design\StoreDesignOptionRequest;
use App\Http\Requests\Design\UpdateDesignOptionRequest;
use App\Models\DesignOption;
use App\Services\DesignOptionService;
use Illuminate\Http\Request;

class DesignOptionController extends Controller
{

    public function __construct(protected  DesignOptionService $designOptionService)
    {
    }
   
    public function index(Request $request)
    {
        $perPage = min(max((int)$request->input('per_page', 10), 1), 100);
        $type = $request->input('type');
        $search = $request->input('search');

        $options = DesignOption::filterDesignOptions($type, $search)
            ->with('media')
            ->latest()
            ->paginate($perPage);

        $types = DesignOptionType::cases();
        
        return view('admin.apps.design-options.index', [
            'catName' => 'design-options',
            'Options' => $options,
            'types' => $types,
            'scrollspy' => 0,
            'simplePage' => 0,
            'title' => 'Design Options'
        ]);
    }

    public function create()
    {
        return view('admin.apps.design-options.create', [
            'catName' => 'design-options',
            'types' => DesignOptionType::cases(),
            'title' => 'Create Design Option',
            'scrollspy' => 0,
            'simplePage' => 0,
        ]);
    }

    public function store(StoreDesignOptionRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        $this->designOptionService->createDesignOption(
            $data, 
            $request->file('image')
        );

        return redirect()->route('admin.design-options.index')
            ->with('success', __('messages.design_option_created'));
    }

    public function edit(DesignOption $designOption)
    {
        return view('admin.apps.design-options.edit', [
            'catName' => 'design-options',
            'designOption' => $designOption,
            'types' => DesignOptionType::cases(),
            'title' => 'Edit Design Option',
            'scrollspy' => 0,
            'simplePage' => 0,
        ]);
    }

    public function update(UpdateDesignOptionRequest $request, DesignOption $designOption)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');
        $this->designOptionService->updateDesignOption(
            $designOption, 
            $data, 
            $request->file('image')
        );

        return redirect()->route('admin.design-options.index')
            ->with('success', __('messages.design_option_updated'));
    }

    public function destroy(DesignOption $designOption)
    {
        $this->designOptionService->deleteDesignOption($designOption);

        return redirect()->route('admin.design-options.index')
            ->with('success', __('messages.design_option_deleted'));
    }
}