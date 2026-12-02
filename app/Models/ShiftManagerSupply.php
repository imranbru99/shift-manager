<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftManagerSupply extends Model
{
    protected $table = 'b0105_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'lead_days', 'contact_name', 'warehouse_name', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
