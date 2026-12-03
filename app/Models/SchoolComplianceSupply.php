<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolComplianceSupply extends Model
{
    protected $table = 'b0360_supply';

    protected $fillable = ['contact_name', 'tax_number', 'pack_qty', 'lead_days', 'next_delivery', 'preferred'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
