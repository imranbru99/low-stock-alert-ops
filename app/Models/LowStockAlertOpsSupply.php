<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LowStockAlertOpsSupply extends Model
{
    protected $table = 'b0011_supply';

    protected $fillable = ['supplier_name', 'item_name', 'lead_days', 'next_delivery', 'contract_until', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
