<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LowStockAlertOpsCash extends Model
{
    protected $table = 'b0011_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'method_name', 'reference_code', 'late_fee'];

    protected $casts = ['due_on' => 'date', 'late_fee' => 'decimal:2'];
}
