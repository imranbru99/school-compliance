<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolComplianceCrew extends Model
{
    protected $table = 'b0360_crew';

    protected $fillable = ['phone_no', 'active_crew', 'station_name', 'skill_name', 'review_on', 'hourly_rate'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'hourly_rate' => 'decimal:2'];
}
