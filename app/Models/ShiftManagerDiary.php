<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftManagerDiary extends Model
{
    protected $table = 'b0105_diary';

    protected $fillable = ['entry_title', 'location_name', 'entry_body', 'severity', 'attachment_ref', 'public_flag'];

    protected $casts = ['public_flag' => 'boolean'];
}
