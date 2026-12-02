<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripPlan extends Model
{
    protected $table = 'trip_plans';

    protected $fillable = ['trip', 'start_on', 'end_on', 'base', 'missing'];

    protected $casts = ['start_on' => 'date', 'end_on' => 'date'];
}
