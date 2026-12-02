<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LowStockAlertOpsParty extends Model
{
    protected $table = 'b0011_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'account_note', 'external_ref'];

    protected $casts = ['lifetime_spend' => 'decimal:2'];
}
