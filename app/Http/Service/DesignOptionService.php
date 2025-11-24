<?php

namespace App\Http\Service;

use App\Models\Design;
use App\Models\DesignOption;


class DesignOptionService
{
        public function syncForDesign(Design $design, array $optionsInput): void
    {
        if (empty($optionsInput)) {
            $design->options()->detach();
            return;
        }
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


    // public function calculateOptionsTotal(array $optionsInput): float
    // {
    //     if (empty($optionsInput)) return 0;

    //     $inputCollection = collect($optionsInput);
    //     $dbOptions = DesignOption::whereIn('id', $inputCollection->pluck('id'))
    //         ->get()
    //         ->keyBy('id');

    //     return $inputCollection->sum(function ($item) use ($dbOptions) {
    //         $dbModel = $dbOptions->get($item['id']);
    //         return $dbModel ? ($dbModel->price_adjustment * ($item['quantity'] ?? 1)) : 0;
    //     });
    // }
}
// namespace App\Http\Service\Global;

// use App\Models\Design;
// use App\Models\DesignOption;

// class DesignOptionService
// {
//     public function syncForDesign(Design $design, array $optionsInput)
//     {
//         $syncData = $this->prepareSyncData($optionsInput);
//         $design->options()->sync($syncData);
//     }

//     protected function prepareSyncData(array $optionsInput): array
//     {
//         $inputCollection = collect($optionsInput);
//         $dbOptions = DesignOption::whereIn('id', $inputCollection->pluck('id'))
//             ->get()
//             ->keyBy('id');

//         return $inputCollection
//             ->filter(fn($item) => $dbOptions->has($item['id']))
//             ->mapWithKeys(function ($item) use ($dbOptions) {
//                 $dbModel = $dbOptions->get($item['id']);
//                 return [
//                     $item['id'] => [
//                         'quantity'          => $item['quantity'] ?? 1,
//                         'price_at_purchase' => $dbModel->price_adjustment,
//                     ]
//                 ];
//             })->all();
//     }
// }

