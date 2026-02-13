<?php

namespace App\Entities\Relations;

use App\Models\AuthenticatableOtp;
use App\Models\DeviceToken;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait UserRelations
{
    public function deviceTokens(): MorphMany
    {
        return $this->morphMany(DeviceToken::class, 'tokenable');
    }

    #get the latest OTP token
    public function latestOTPToken(): MorphOne
    {
        return $this->morphOne(AuthenticatableOtp::class, 'authenticatable')
            ->latestOfMany();
    }


    public function OTPTokens(): MorphMany
    {
        return $this->morphMany(AuthenticatableOtp::class, 'authenticatable')
            ->whereActive(true)->latest();
    }
}
