<?php

namespace App\Entities\Casting;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait UserCastingTraits
{
    protected function avatar(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => ($this->getFirstMediaUrl('avatar') != '' ? $this->getFirstMediaUrl('avatar') :
                asset('dashboardAssets/app-assets/images/logo/logo.png')),
        );
    }

}
