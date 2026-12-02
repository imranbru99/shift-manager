<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftManagerParty extends Model
{
    protected $table = 'b0105_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'city_name', 'external_ref'];

    protected $casts = [];
}
