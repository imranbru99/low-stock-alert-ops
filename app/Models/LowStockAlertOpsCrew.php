<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LowStockAlertOpsCrew extends Model
{
    protected $table = 'b0011_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'hours_week', 'station_name', 'crew_note'];

    protected $casts = [];
}
