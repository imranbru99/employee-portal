<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePortalSupply extends Model
{
    protected $table = 'b0968_supply';

    protected $fillable = ['supplier_name', 'item_name', 'contact_name', 'contract_until', 'quality_ok', 'supply_note'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
