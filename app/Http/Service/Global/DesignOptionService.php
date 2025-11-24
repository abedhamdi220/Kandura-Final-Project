<?php

namespace App\Http\Service\Global;

use App\Models\Design;
use App\Models\DesignOption;

class DesignOptionService
{
    public function syncForDesign(Design $design, array $optionsInput)
    {
        $syncData = $this->prepareSyncData($optionsInput);
        $design->options()->sync($syncData);
    }

    protected function prepareSyncData(array $optionsInput): array
    {
        $inputCollection = collect($optionsInput);
        $dbOptions = DesignOption::whereIn('id', $inputCollection->pluck('id'))
            ->get()
            ->keyBy('id');

        return $inputCollection
            ->filter(fn($item) => $dbOptions->has($item['id']))
            ->mapWithKeys(function ($item) use ($dbOptions) {
                $dbModel = $dbOptions->get($item['id']);
                return [
                    $item['id'] => [
                        'quantity'          => $item['quantity'] ?? 1,
                        'price_at_purchase' => $dbModel->price_adjustment,
                    ]
                ];
            })->all();
    }
}
    // public function syncForDesign(Design $design, array $optionsInput)
    // {
    //     if (empty($optionsInput)) {

    //         $design->options()->detach();
    //         return;
    //     }
    //     $syncData = $this->prepareSyncData($optionsInput);
    //     $design->options()->sync($syncData);
    // }


    // protected function prepareSyncData(array $optionsInput): array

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
    //     return $syncData;
    // }
