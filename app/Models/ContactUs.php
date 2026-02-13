<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
    use HasFactory;

    protected $fillable = ['name','phone', 'message','status','solved_by'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function scopeOfSearch($query, $search)
    {
        return $query->where('name', 'like', "%$search%")
                ->orWhere('phone', 'like', "%$search%");

    }
}
