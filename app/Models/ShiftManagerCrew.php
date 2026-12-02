<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftManagerCrew extends Model
{
    protected $table = 'b0105_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'station_name', 'review_on', 'badge_code', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
