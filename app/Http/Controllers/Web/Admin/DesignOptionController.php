<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\DesignOptionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Designs\StoreDesignOptionRequest;
use App\Http\Requests\Designs\UpdateDesignOptionRequest;
use App\Models\DesignOption;
use Illuminate\Http\Request;

class DesignOptionController extends Controller
{
    public function index(Request $request)
    {
    $perPage = min(max((int)$request->input('per_page', 10), 1), 100);
        $type = $request->input('type');
        $search = $request->input('search');

        $options = DesignOption::filterDesignOptions($type, $search)
                               ->latest()
                               ->paginate($perPage);

        $types = DesignOptionType::cases();
        return view('admin.design-options.index', [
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
        return view('admin.design-options.create', [
            'catName' => 'design-options',
            'types' => DesignOptionType::cases(),
            'title' => 'Create Design Option',
            'scrollspy' => 0,
            'simplePage' => 0,
        ]);
    }

    public function store(StoreDesignOptionRequest $request)
    {
        DesignOption::create($request->validated());
        return redirect()->route('admin.design-options.index')
            ->with('success', 'Design Option Created Successfully');
    }

    public function edit(DesignOption $designOption)
    {
        return view('admin.design-options.edit', [
            'catName' => 'design-options',
            'designOption' => $designOption,
            'types' => DesignOptionType::cases(),
            'currentDesignOptionId' => $designOption->id,
            'title' => 'Edit Design Option',
            'scrollspy' => 0,
            'simplePage' => 0,
        ]);
    }

    public function update(UpdateDesignOptionRequest $request, DesignOption $designOption)
    {
        $designOption->update($request->validated());
        return redirect()->route('admin.design-options.index')
            ->with('success', 'Design Option Updated Successfully');
    }

    public function destroy(DesignOption $designOption)
    {
        $designOption->delete();
        return redirect()->route('admin.design-options.index')
            ->with('success', 'Design Option Deleted Successfully');
    }
}
