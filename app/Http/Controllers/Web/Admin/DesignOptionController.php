<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\DesignOptionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Designs\StoreDesignOptionRequest;
use App\Models\DesignOption;
use Illuminate\Http\Request;

class DesignOptionController extends Controller
{
    /**
     * عرض قائمة الخيارات (Read)
     */
    public function index(Request $request)
    {
        $perPage = min(max((int)$request->input('per_page', 10), 1), 100);
        $type = $request->input('type');
        $search = $request->input('search');

        $options = DesignOption::filterDesignOptions($type, $search)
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

    /**
     * عرض صفحة الإضافة (Create Form)
     */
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

    /**
     * حفظ الخيار الجديد (Store)
     */
    public function store(StoreDesignOptionRequest $request)
    {
        DesignOption::create($request->validated());
        return redirect()->route('admin.design-options.index')
            ->with('success', __('messages.design_option_created'));
    }

    // تم حذف دوال edit, update, destroy لمنع التعديل والحذف
}