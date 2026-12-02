<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LowStockAlertOpsRecord extends Model
{
    protected $table = 'b0011_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'on_hand', 'priority_band', 'sequence_no'];

    protected $casts = [];
}
