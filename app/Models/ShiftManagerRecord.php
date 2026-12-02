<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftManagerRecord extends Model
{
    protected $table = 'b0105_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'priority_band', 'quantity_count', 'handler_name'];

    protected $casts = [];
}
