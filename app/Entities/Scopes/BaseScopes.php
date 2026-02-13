<?php

namespace App\Entities\Scopes;


trait BaseScopes
{
    public function scopeActive($query, $value)
    {
        return $query->where('is_active', $value);
    }
    public function scopeName($query, $value)
    {
        return $query->where('name', 'like', '%' . $value . '%');
    }
}
