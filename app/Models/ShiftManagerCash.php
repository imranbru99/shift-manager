<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftManagerCash extends Model
{
    protected $table = 'b0105_cash';

    protected $fillable = ['money_title', 'due_on', 'paid_amount', 'money_state', 'reference_code', 'receipt_sent'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
