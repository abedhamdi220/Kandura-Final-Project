<?php

namespace App\Http\Service\Global;

use App\Models\Design;
use App\Models\DesignOption;
use Illuminate\Support\Facades\DB;

class DesignService
{
    public function __construct(protected DesignOptionService $service) {}

    public function getDesigns(array $filters, $user, $guard = 'customer')
    {
        $query = Design::with(['size', 'options', 'media', 'customer']);

        if ($guard === 'customer') {
            if (isset($filters['mine']) && $filters['mine']) {
                $query->ownedBy($user->id);
            } elseif (isset($filters['others']) && $filters['others']) {
                $query->notOwnedBy($user->id)->active();
            } else {
                $query->active();
            }
        }
        return $query->filter($filters)->paginate(10);
    }
    public function createDesign(array $data, $customerId)
    {
        return DB::transaction(function () use ($data, $customerId) {
            $design = Design::create([
                'customer_id' => $customerId,
                'size_id' => $data['size_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'total_price' => $data['total_price'],
                'is_active' => true,
            ]);
            if (!empty($data['options'])) {
                $this->service->syncForDesign($design, $data['options']);
            }
            if (isset($data['images'])) {
                store_media($design, $data['images'], 'uploads/designs');
            }
            return $design->load(['options', 'media']);
        });
    }
    public function updateDesign(array $data, Design $design)
    {
        return DB::transaction(function () use ($data, $design) {
            $design->update([
                'size_id' => $data['size_id'] ?? $design->size_id,
                'name' => $data['name'] ?? $design->name,
                'description' => $data['description'] ?? $design->description,
                'total_price' => $data['total_price'] ?? $design->total_price,
                'is_active' => $data['is_active'] ?? $design->is_active,
            ]);
            if (!empty($data['options'])) {
                $this->service->syncForDesign($design, $data['options']);
            }
            if (isset($data['images'])) {
                update_media($design, $data['images'], 'uploads/designs', true);
            }
            return $design->refresh()->load(['options', 'media']);
        });
    }
    public function deleteDesign($design)
    {
        delete_media($design);
        $design->delete();
    }

    // protected function syncOptions(Design $design, array $optionsInput)
    // {
    //     $syncData = [];
    //     $optionIds = array_column($optionsInput, 'id');
    //     $dbOptions = DesignOption::whereIn('id', $optionIds)->get()->keyBy('id');
    //     foreach ($optionsInput as $opt) {
    //         $optionModel = $dbOptions->get($opt['id']);
    //         if ($optionModel) {
    //             $syncData[$opt['id']] = [
    //                 'quantity' => $opt['quantity'] ?? 1,
    //                 'price_at_purchase' => $optionModel->price_adjustment
    //             ];
    //         }
    //     }
    //     $design->options()->sync($syncData);
    // }
}
