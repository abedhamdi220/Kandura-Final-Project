<?php

namespace App\Traits;

use App\Models\DeviceToken;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasDeviceTokens
{
    
    public function deviceTokens(): MorphMany
    {
        return $this->morphMany(DeviceToken::class, 'tokenable');
    }

   
    public function addDeviceToken(string $token)
    {
        return $this->deviceTokens()->firstOrCreate(['token' => $token]);
    }

    
    public function removeDeviceToken(string $token)
    {
        return $this->deviceTokens()->where('token', $token)->delete();
    }
    
    public function getTokensAttribute()
    {
        return $this->deviceTokens()->pluck('token')->all();
    }
}