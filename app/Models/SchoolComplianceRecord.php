<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolComplianceRecord extends Model
{
    protected $table = 'b0360_record';

    protected $fillable = ['control_name', 'rule_ref', 'next_due', 'passed_check', 'quantity_count', 'window_start'];

    protected $casts = ['next_due' => 'date', 'passed_check' => 'boolean', 'window_start' => 'datetime'];
}
