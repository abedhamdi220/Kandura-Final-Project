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
        $ids = $this->prepareSyncData($optionsInput);

        $design->options()->sync($ids);
    }


    protected function prepareSyncData(array $optionsInput): array
    {
        $inputCollection = collect($optionsInput);
        
        if (!is_array($inputCollection->first())) {
            return DesignOption::whereIn('id', $inputCollection)->pluck('id')->toArray();
        }
        return DesignOption::whereIn('id', $inputCollection->pluck('id'))
            ->pluck('id')
            ->toArray();
    }
}
