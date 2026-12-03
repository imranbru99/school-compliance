<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolComplianceParty extends Model
{
    protected $table = 'b0360_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'due_on', 'source_name'];

    protected $casts = ['enrolled_on' => 'date', 'due_on' => 'date'];
}
