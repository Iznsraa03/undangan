<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'phone_number',
        'is_invited',
        'is_opened',
    ];

    /**
     * Get the wishes from the guest.
     */
    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class);
    }
}
