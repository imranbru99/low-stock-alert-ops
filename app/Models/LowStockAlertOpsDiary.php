<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LowStockAlertOpsDiary extends Model
{
    protected $table = 'b0011_diary';

    protected $fillable = ['entry_title', 'happened_on', 'closed_flag', 'severity', 'attachment_ref', 'minutes_spent'];

    protected $casts = ['happened_on' => 'date', 'closed_flag' => 'boolean'];
}
