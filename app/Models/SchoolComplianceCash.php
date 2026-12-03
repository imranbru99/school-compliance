<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolComplianceCash extends Model
{
    protected $table = 'b0360_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'due_on', 'net_amount', 'tax_amount', 'money_state'];

    protected $casts = ['approved_flag' => 'boolean', 'due_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
