<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolComplianceDiary extends Model
{
    protected $table = 'b0360_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'entry_body', 'cost_impact', 'public_flag', 'next_step'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
